// admin-scan.js
// Clean, reusable scanner UI logic for the admin scanner page.
// Exposes initAdminScanner() and auto-initializes when the DOM contains the expected elements.

// Configure pdf.js worker if available
if (window.pdfjsLib) {
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.12.313/pdf.worker.min.js';
}

// NOTE: Use Tesseract.recognize() directly for compatibility across builds.
// This avoids worker/wasm initialization issues in some environments.

function readFileAsDataURL(file) {
    return new Promise((resolve, reject) => {
        const r = new FileReader();
        r.onload = () => resolve(r.result);
        r.onerror = reject;
        r.readAsDataURL(file);
    });
}

// Simple image enhancement: grayscale + contrast stretch + optional binarization
function enhanceCanvasImage(img, scale = 2, doBinarize = false) {
    const canvas = document.createElement('canvas');
    const w = img.naturalWidth || img.width;
    const h = img.naturalHeight || img.height;
    canvas.width = Math.max(800, Math.floor(w * scale));
    canvas.height = Math.max(800, Math.floor(h * scale));
    const ctx = canvas.getContext('2d');
    // draw with smoothing disabled for OCR (preserve edges)
    ctx.imageSmoothingEnabled = false;
    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

    try {
        const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        const data = imgData.data;
        // convert to grayscale and find min/max luminance
        let min = 255, max = 0;
        for (let i = 0; i < data.length; i += 4) {
            const r = data[i], g = data[i+1], b = data[i+2];
            // luminosity
            const lum = Math.round(0.2126*r + 0.7152*g + 0.0722*b);
            data[i] = data[i+1] = data[i+2] = lum;
            if (lum < min) min = lum;
            if (lum > max) max = lum;
        }

        // contrast stretch
        const range = Math.max(1, max - min);
        for (let i = 0; i < data.length; i += 4) {
            let v = data[i];
            v = Math.round((v - min) * 255 / range);
            if (doBinarize) v = v > 128 ? 255 : 0;
            data[i] = data[i+1] = data[i+2] = v;
        }
        ctx.putImageData(imgData, 0, 0);
    } catch (e) {
        // getImageData can fail on cross-origin images; ignore and use drawn image
        console.warn('enhanceCanvasImage: imageData enhancement failed', e);
    }

    return canvas;
}

// Post-process OCR text to remove non-printable characters and common garbage
function postProcessOCR(text) {
    if (!text) return '';
    // remove invisible/emoji/unwanted unicode leaving basic Latin and common punctuation
    text = text.replace(/[^	\n\r\x20-\x7E\u00A0-\u017F]/g, '');
    // normalize curly quotes and dashes
    text = text.replace(/[“”«»„‟]/g, '"');
    text = text.replace(/[‘’‚‛]/g, "'");
    text = text.replace(/[–—−]/g, '-');
    // remove repeated non-alphanumeric punctuation sequences (keep common punctuation)
    text = text.replace(/[^\w\s\-\/:,\.\(\)]{2,}/g, '');
    // common OCR corrections: O -> 0 in numbers
    text = text.replace(/\bO(\d{3,})\b/g, '0$1');
    // collapse excessive whitespace
    text = text.replace(/\s{2,}/g, ' ');
    // trim
    return text.trim();
}

function formatExtractedText(text) {
    if (!text) return '';
    text = text.replace(/\r/g, '\n');
    text = text.replace(/\n\s*\n+/g, '\n\n');
    text = text.replace(/\s+$/gm, '');
    text = text.replace(/[ \t]{2,}/g, ' ');
    return text.trim();
}

async function processImageFile(file, previewArea, progressCallback) {
    const dataURL = await readFileAsDataURL(file);
    // show a preview image first
    previewArea.innerHTML = `<img id="_tmp_preview_img" src="${dataURL}" class="img-fluid mb-2" style="max-height:800px; width:auto; display:block; margin:0 auto;">`;
    const img = document.getElementById('_tmp_preview_img');
    await new Promise(resolve => { if (img.complete) return resolve(); img.onload = () => resolve(); img.onerror = () => resolve(); });

    const useEnhanced = document.getElementById('enhancedOCRToggle')?.checked;

    if (useEnhanced) {
        // enhanced pipeline: upscale + contrast/stretch + whitelist + post-processing
        const canvas = enhanceCanvasImage(img, 2.5, false);
        try { previewArea.innerHTML = ''; previewArea.appendChild(canvas); } catch(e) {}

        if (!window.Tesseract || typeof Tesseract.recognize !== 'function') throw new Error('Tesseract.js not available');
        const dataForOCR = canvas.toDataURL('image/png');
        const res = await Tesseract.recognize(dataForOCR, 'eng', { logger: progressCallback, tessedit_char_whitelist: 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-.,:/()\n ' });
        const text = res && res.data && res.data.text ? res.data.text : (res && res.text ? res.text : '');
        return formatExtractedText(postProcessOCR(text));
    } else {
        // default (safer) pipeline: simple preview OCR without altering image aggressively
        if (!window.Tesseract || typeof Tesseract.recognize !== 'function') throw new Error('Tesseract.js not available');
        const res = await Tesseract.recognize(dataURL, 'eng', { logger: progressCallback });
        const text = res && res.data && res.data.text ? res.data.text : (res && res.text ? res.text : '');
        return formatExtractedText(text);
    }
}

async function processPdf(file, previewArea, progressCallback) {
    if (!window.pdfjsLib) throw new Error('pdf.js not loaded');
    const arrayBuffer = await file.arrayBuffer();
    const loadingTask = pdfjsLib.getDocument({ data: arrayBuffer });
    const pdf = await loadingTask.promise;
    let collected = '';
    const maxPages = Math.min(pdf.numPages, 5);
    previewArea.innerHTML = '';

    const useEnhanced = document.getElementById('enhancedOCRToggle')?.checked;

    for (let i = 1; i <= maxPages; i++) {
        const page = await pdf.getPage(i);

        // try extract text first (fast path)
        const textContent = await page.getTextContent();
        const pageText = textContent.items.map(it => it.str).join(' ');

        if (pageText && pageText.trim().length > 100) {
            collected += pageText + '\n\n';
            if (i === 1) {
                const viewport = page.getViewport({ scale: 1.5 });
                const canvas = document.createElement('canvas');
                canvas.width = viewport.width;
                canvas.height = viewport.height;
                await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;
                previewArea.appendChild(canvas);
            }
        } else {
            if (useEnhanced) {
                // enhanced: high-res render + enhance + OCR + postProcess
                const viewport = page.getViewport({ scale: 3 });
                const canvas = document.createElement('canvas');
                canvas.width = viewport.width;
                canvas.height = viewport.height;
                await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;
                const img = new Image();
                img.src = canvas.toDataURL('image/png');
                await new Promise(r => { img.onload = r; img.onerror = r; });
                const enhanced = enhanceCanvasImage(img, 1.0, false);
                if (i === 1) previewArea.appendChild(enhanced);

                const dataURL = enhanced.toDataURL('image/png');
                if (!window.Tesseract || typeof Tesseract.recognize !== 'function') throw new Error('Tesseract.js not available');
                const res = await Tesseract.recognize(dataURL, 'eng', { logger: progressCallback, tessedit_char_whitelist: 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-.,:/()\n ' });
                const text = res && res.data && res.data.text ? res.data.text : (res && res.text ? res.text : '');
                collected += postProcessOCR(text) + '\n\n';
            } else {
                // default: render at moderate resolution and OCR without enhancement
                const viewport = page.getViewport({ scale: 1.5 });
                const canvas = document.createElement('canvas');
                canvas.width = viewport.width;
                canvas.height = viewport.height;
                await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;
                if (i === 1) previewArea.appendChild(canvas);
                const dataURL = canvas.toDataURL('image/png');
                if (!window.Tesseract || typeof Tesseract.recognize !== 'function') throw new Error('Tesseract.js not available');
                const res = await Tesseract.recognize(dataURL, 'eng', { logger: progressCallback });
                const text = res && res.data && res.data.text ? res.data.text : (res && res.text ? res.text : '');
                collected += text + '\n\n';
            }
        }
    }
    return formatExtractedText(collected);
}

async function processDocx(file) {
    if (!window.mammoth) throw new Error('Mammoth.js not loaded');
    const arrayBuffer = await file.arrayBuffer();
    // Use extractRawText for simpler plain text
    const result = await mammoth.extractRawText({ arrayBuffer });
    return formatExtractedText(result && result.value ? result.value : '');
}

exported = {};
function initAdminScanner() {
    console.log('initAdminScanner() called - checking if already initialized');
    if (window.adminScannerAlreadyInit) {
        console.warn('initAdminScanner already initialized, skipping');
        return;
    }
    window.adminScannerAlreadyInit = true;
    console.log('initAdminScanner initializing...');
    
    const dropzone = document.getElementById('dropzone');
    const docInput = document.getElementById('documentFile');
    const chooseBtn = document.getElementById('chooseFileBtn');
    const runBtn = document.getElementById('run-ocr');
    const resetBtn = document.getElementById('resetBtn');
    const previewArea = document.getElementById('previewArea');
    const spinner = document.getElementById('processingSpinner');
    const progressText = document.getElementById('processingProgress');
    const extractedText = document.getElementById('extractedText');
    const copyBtn = document.getElementById('copy-text');
    const downloadLink = document.getElementById('download-text');
    const saveBtn = document.getElementById('save-server');
    const saveStatus = document.getElementById('save-status');

    if (!dropzone || !docInput || !previewArea || !runBtn || !extractedText) return;

    // Helpers
    function setSpinner(visible) {
        if (spinner) spinner.classList.toggle('d-none', !visible);
    }

    function onProgress(m) {
        if (!progressText) return;
        if (m && m.progress != null) {
            progressText.textContent = `${m.status || ''} ${(m.progress*100).toFixed(0)}%`;
        }
    }

    // CRITICAL: Clone input to remove any duplicate listeners that may have been added
    const cleanInput = docInput.cloneNode(true);
    docInput.parentNode.replaceChild(cleanInput, docInput);

    // File change
    cleanInput.addEventListener('change', (e) => {
        const file = e.target.files && e.target.files[0];
        if (!file) return;
        previewArea.innerHTML = '';
        if (file.type.startsWith('image/')) {
            const img = document.createElement('img');
            img.className = 'img-fluid mb-2';
            img.style.maxHeight = '800px';
            img.style.display = 'block';
            img.style.margin = '0 auto';
            img.src = URL.createObjectURL(file);
            previewArea.appendChild(img);
        } else {
            previewArea.innerHTML = `<div class="alert alert-info">${file.name} (${(file.size/1024/1024).toFixed(2)} MB)</div>`;
        }
    });

    // ===== ALTERNATIVE: Use Paste for file upload =====
    document.addEventListener('paste', (e) => {
        const items = e.clipboardData?.items;
        if (!items) return;
        
        for (let item of items) {
            if (item.kind === 'file') {
                const file = item.getAsFile();
                if (file) {
                    // Manually trigger the change handler
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    cleanInput.files = dataTransfer.files;
                    cleanInput.dispatchEvent(new Event('change', { bubbles: true }));
                    e.preventDefault();
                    return;
                }
            }
        }
    });

    // File selection via button - use hidden input programmatically
    let pickerOpen = false;
    chooseBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        
        // Prevent opening multiple pickers
        if (pickerOpen) return;
        pickerOpen = true;
        
        // Create a temporary file input instead of using the persistent one
        const tempInput = document.createElement('input');
        tempInput.type = 'file';
        tempInput.accept = '.pdf,.jpg,.jpeg,.png,.tif,.tiff,.docx';
        tempInput.style.display = 'none';
        
        const cleanup = () => {
            pickerOpen = false;
            if (document.body.contains(tempInput)) {
                document.body.removeChild(tempInput);
            }
        };
        
        tempInput.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (file) {
                // Transfer to the main input
                const dt = new DataTransfer();
                dt.items.add(file);
                cleanInput.files = dt.files;
                cleanInput.dispatchEvent(new Event('change', { bubbles: true }));
            }
            cleanup();
        });
        
        // If user cancels (closes dialog without selecting), clean up
        tempInput.addEventListener('cancel', cleanup);
        
        document.body.appendChild(tempInput);
        tempInput.click();
        
        // Failsafe: cleanup after 10 seconds if neither change nor cancel fired
        setTimeout(() => {
            if (document.body.contains(tempInput)) {
                cleanup();
            }
        }, 10000);
    });

    // Drag & drop on dropzone
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(evt => {
        dropzone.addEventListener(evt, (e) => { e.preventDefault(); e.stopPropagation(); });
    });
    ['dragenter', 'dragover'].forEach(evt => dropzone.addEventListener(evt, () => {
        dropzone.classList.add('border-primary', 'bg-light');
        dropzone.style.opacity = '0.8';
    }));
    ['dragleave', 'drop'].forEach(evt => dropzone.addEventListener(evt, () => {
        dropzone.classList.remove('border-primary', 'bg-light');
        dropzone.style.opacity = '1';
    }));

    dropzone.addEventListener('drop', (e) => {
        const files = e.dataTransfer?.files;
        if (!files || files.length === 0) return;
        const file = files[0]; // Take first file
        const dt = new DataTransfer();
        dt.items.add(file);
        cleanInput.files = dt.files;
        cleanInput.dispatchEvent(new Event('change', { bubbles: true }));
    });

    // Dropzone click - show helpful message instead of opening picker
    dropzone.addEventListener('click', (e) => {
        if (e.target.tagName === 'BUTTON' || e.target.closest('button')) {
            return;
        }
        // Don't do anything, let the button handle it
    });

    // Reset
    resetBtn?.addEventListener('click', () => {
        cleanInput.value = '';
        previewArea.innerHTML = '';
        extractedText.value = '';
        saveStatus.innerHTML = '';
    });

    // Process
    runBtn.addEventListener('click', async () => {
        const file = cleanInput.files && cleanInput.files[0];
        if (!file) { alert('Please choose a file first.'); return; }

        try {
            setSpinner(true);
            extractedText.value = '';

            let text = '';
            if (file.type.startsWith('image/') || /\.(jpe?g|png|tiff?)$/i.test(file.name)) {
                text = await processImageFile(file, previewArea, onProgress);
            } else if (file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf')) {
                text = await processPdf(file, previewArea, onProgress);
            } else if (file.name && file.name.toLowerCase().endsWith('.docx')) {
                text = await processDocx(file);
            } else {
                throw new Error('Unsupported file type. Use image, PDF, or DOCX.');
            }

            extractedText.value = text;
            // prepare download link
            downloadLink.href = 'data:text/plain;charset=utf-8,' + encodeURIComponent(text || '');
        } catch (err) {
            console.error('OCR error:', err);
            alert('Error: ' + (err.message || err));
        } finally {
            setSpinner(false);
            onProgress({ progress: 0, status: '' });
        }
    });

    // Copy
    copyBtn?.addEventListener('click', () => {
        extractedText.select();
        document.execCommand('copy');
        const original = copyBtn.textContent;
        copyBtn.textContent = 'Copied!';
        setTimeout(() => copyBtn.textContent = original, 1500);
    });

    // Save to server (example POST - adjust endpoint to your API)
    saveBtn?.addEventListener('click', async () => {
        const file = docInput.files && docInput.files[0];
        const text = extractedText.value || '';
        if (!file) { alert('Please choose a file first.'); return; }
        saveBtn.disabled = true; saveStatus.innerHTML = 'Saving...';
        try {
            const form = new FormData();
            form.append('file', file);
            form.append('ocr_text', text);
            form.append('title', file.name || 'Document');

            const resp = await fetch('/RHU%20SYSTEM/public/api/document.php?action=upload', { method: 'POST', body: form, credentials: 'same-origin' });
            const json = await resp.json();
            if (json.success) saveStatus.innerHTML = '<div class="alert alert-success py-1">Saved (ID: ' + json.id + ')</div>';
            else saveStatus.innerHTML = '<div class="alert alert-danger py-1">Save failed: ' + (json.message || 'Unknown') + '</div>';
        } catch (err) {
            console.error(err);
            saveStatus.innerHTML = '<div class="alert alert-danger py-1">Save failed: ' + err.message + '</div>';
        } finally { saveBtn.disabled = false; }
    });
}

// Auto-init when page contains the expected elements - but only once
let adminScannerInitialized = false;
if (!adminScannerInitialized && (document.readyState === 'complete' || document.readyState === 'interactive')) {
    setTimeout(() => { 
        if (!adminScannerInitialized) {
            try { initAdminScanner(); adminScannerInitialized = true; } catch(e){}
        }
    }, 50);
} else if (!adminScannerInitialized) {
    document.addEventListener('DOMContentLoaded', function(){ 
        if (!adminScannerInitialized) {
            try { initAdminScanner(); adminScannerInitialized = true; } catch(e){} 
        }
    });
}

// Export for manual usage in console if needed
window.initAdminScanner = initAdminScanner;
