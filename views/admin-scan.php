<?php
// Simple Admin Scanner page
// Place this file in views/ and open it via your app routing or directly for testing.
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Document Scanner</title>
    <link href="/RHU%20SYSTEM/assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="mb-3">Document Scanner & OCR</h3>
            <p class="text-muted">Upload an image, PDF or DOCX to extract editable text client-side (Tesseract.js / pdf.js / Mammoth.js).</p>

            <div id="dropzone" class="border rounded p-4 mb-3 text-center" style="min-height:320px; background:#fff;">
                <p class="mb-2">Drag & drop files here or click to choose</p>
                <div class="mb-3">
                    <input id="documentFile" type="file" accept=".pdf,.jpg,.jpeg,.png,.tif,.tiff,.docx" class="form-control d-none">
                    <button id="chooseFileBtn" class="btn btn-outline-primary">Choose File</button>
                    <button id="run-ocr" class="btn btn-primary ms-2">Process</button>
                    <button id="resetBtn" class="btn btn-secondary ms-2">Reset</button>
                </div>
                <div id="previewArea" class="mx-auto" style="max-width:720px; width:100%;"></div>
                <div id="processingSpinner" class="text-center my-2 d-none">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div id="processingProgress" class="small text-muted mt-2"></div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <label class="form-label">Extracted Text</label>
                    <textarea id="extractedText" class="form-control" rows="12" placeholder="OCR output will appear here..."></textarea>
                    <div class="mt-2 d-flex gap-2">
                        <button id="copy-text" class="btn btn-outline-secondary btn-sm">Copy Text</button>
                        <a id="download-text" class="btn btn-success btn-sm" href="#" download="ocr-result.txt">Download</a>
                        <button id="save-server" class="btn btn-primary btn-sm">Save to Server</button>
                    </div>
                    <div id="save-status" class="mt-2"></div>
                </div>
            </div>
        </div>
    </div>
    <p class="text-muted small mt-3">Client-side OCR uses Tesseract.js (may be slow for large files). For production, consider server-side OCR for batch/large files.</p>
</div>

<!-- Libraries -->
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@4.0.2/dist/tesseract.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.12.313/pdf.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.12.313/pdf.worker.min.js"></script>
<script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>

<!-- Admin scanner logic -->
<script src="/RHU%20SYSTEM/assets/js/admin-scan.js"></script>
</body>
</html>
