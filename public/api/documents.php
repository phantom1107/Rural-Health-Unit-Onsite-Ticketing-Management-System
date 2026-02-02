<?php
require_once __DIR__ . '/../../app/autoload.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Auth;
use App\Database;
use App\Security;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Spatie\PdfToText\Pdf;
use PhpOffice\PhpWord\IOFactory;

// Helper function to format extracted text
function formatExtractedText($text) {
    // Remove excessive whitespace
    $text = preg_replace('/\s+/', ' ', $text);
    
    // Split into paragraphs on double newlines
    $paragraphs = preg_split('/\n\s*\n/', $text);
    
    // Format each paragraph
    $formatted = array_map(function($p) {
        return trim($p);
    }, $paragraphs);
    
    // Join paragraphs with proper spacing
    return implode("\n\n", array_filter($formatted));
}

// Start secure session
Security::startSecureSession();

// Initialize authentication
$auth = new Auth();
$db = Database::getInstance();

// Ensure user is logged in and has appropriate role
if (!$auth->check() || !$auth->hasAnyRole(['superadmin', 'admin', 'clerk', 'nurse', 'doctor'])) {
    http_response_code(403);
    die(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

// Handle document upload and OCR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'upload':
            try {
                // Validate file upload
                if (!isset($_FILES['file'])) {
                    throw new Exception('No file uploaded');
                }

                $file = $_FILES['file'];
                $title = $_POST['title'] ?? '';
                $patientId = $_POST['patient_id'] ? intval($_POST['patient_id']) : null;
                $tags = $_POST['tags'] ? json_encode(array_map('trim', explode(',', $_POST['tags']))) : null;

                // Validate file type
                $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/tiff', 
                               'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                
                if (!in_array($file['type'], $allowedTypes)) {
                    throw new Exception('Invalid file type');
                }

                // Create upload directory if it doesn't exist
                $uploadDir = __DIR__ . '/../../storage/documents/' . date('Y/m');
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                // Generate unique filename
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . '_' . time() . '.' . $ext;
                $filepath = $uploadDir . '/' . $filename;

                // Move uploaded file
                if (!move_uploaded_file($file['tmp_name'], $filepath)) {
                    throw new Exception('Failed to save file');
                }

                // Insert document record
                $sql = "INSERT INTO documents (
                    title, patient_id, uploaded_by, file_name, file_path, 
                    file_type, file_size, mime_type, tags
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = $db->prepare($sql);
                $stmt->execute([
                    $title,
                    $patientId,
                    $auth->getId(),
                    $file['name'],
                    str_replace(__DIR__ . '/../../', '', $filepath), // Store relative path
                    pathinfo($file['name'], PATHINFO_EXTENSION),
                    $file['size'],
                    $file['type'],
                    $tags
                ]);

                $documentId = $db->lastInsertId();

                // Process document with OCR using system command
                $extractedText = '';
                $ocrStatus = 'completed';
                
                try {
                    // Create a temporary directory for processing
                    $tempDir = __DIR__ . '/../../storage/temp';
                    if (!is_dir($tempDir)) {
                        mkdir($tempDir, 0755, true);
                    }
                    
                    if (strpos($file['type'], 'image/') === 0) {
                        // For images, use Tesseract OCR if installed
                        if (PHP_OS_FAMILY === 'Windows') {
                            $tesseractCmd = 'C:\Program Files\Tesseract-OCR\tesseract.exe';
                        } else {
                            $tesseractCmd = 'tesseract';
                        }
                        
                        $outputBase = $tempDir . '/' . pathinfo($filename, PATHINFO_FILENAME);
                        $cmd = sprintf('"%s" "%s" "%s"', $tesseractCmd, $filepath, $outputBase);
                        
                        exec($cmd . " 2>&1", $output, $returnCode);
                        
                        if ($returnCode === 0 && file_exists($outputBase . '.txt')) {
                            $extractedText = file_get_contents($outputBase . '.txt');
                            unlink($outputBase . '.txt'); // Clean up
                        } else {
                            throw new Exception("OCR processing failed: " . implode("\n", $output));
                        }
                    } 
                    else if ($file['type'] === 'application/pdf') {
                        // For PDFs, use pdftotext if installed
                        if (PHP_OS_FAMILY === 'Windows') {
                            $pdftotextCmd = 'C:\Program Files\xpdf-tools\bin64\pdftotext.exe';
                        } else {
                            $pdftotextCmd = 'pdftotext';
                        }
                        
                        $outputFile = $tempDir . '/' . pathinfo($filename, PATHINFO_FILENAME) . '.txt';
                        $cmd = sprintf('"%s" "%s" "%s"', $pdftotextCmd, $filepath, $outputFile);
                        
                        exec($cmd . " 2>&1", $output, $returnCode);
                        
                        if ($returnCode === 0 && file_exists($outputFile)) {
                            $extractedText = file_get_contents($outputFile);
                            unlink($outputFile); // Clean up
                        } else {
                            throw new Exception("PDF text extraction failed: " . implode("\n", $output));
                        }
                    }
                    else {
                        // For other document types, store a message
                        $extractedText = "Document type not supported for text extraction. Please install appropriate tools.";
                        $ocrStatus = 'unsupported';
                    }

                    // Format the extracted text
                    if ($extractedText) {
                        $extractedText = formatExtractedText($extractedText);
                    }

                } catch (Exception $e) {
                    $ocrStatus = 'failed';
                    $extractedText = 'Text extraction failed: ' . $e->getMessage();
                }
                
                // Update document with OCR results
                $db->query(
                    "UPDATE documents SET 
                        ocr_status = ?, 
                        ocr_text = ?,
                        processed_at = NOW() 
                    WHERE id = ?",
                    [$ocrStatus, $extractedText, $documentId]
                );

                // Return results
                echo json_encode([
                    'success' => true,
                    'message' => 'Document processed successfully',
                    'data' => [
                        'id' => $documentId,
                        'status' => $ocrStatus,
                        'extracted_text' => $extractedText
                    ]
                ]);

            } catch (Exception $e) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => $e->getMessage()
                ]);
            }
            break;

        case 'save':
            try {
                // Read JSON payload
                $data = json_decode(file_get_contents('php://input'), true);
                if (!isset($data['text']) || !isset($data['filename'])) {
                    throw new Exception('Missing text or filename');
                }

                $textsDir = __DIR__ . '/../../storage/texts';
                if (!is_dir($textsDir)) {
                    mkdir($textsDir, 0755, true);
                }

                // sanitize filename
                $filename = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $data['filename']);
                $filepath = $textsDir . '/' . $filename;

                if (file_put_contents($filepath, $data['text']) === false) {
                    throw new Exception('Failed to save text file');
                }

                echo json_encode([
                    'success' => true,
                    'message' => 'Text saved successfully',
                    'filepath' => str_replace(__DIR__ . '/../../', '', $filepath)
                ]);
            } catch (Exception $e) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => $e->getMessage()
                ]);
            }
            break;

        default:
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Invalid action'
            ]);
            break;
    }
} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
}