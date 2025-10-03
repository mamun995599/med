<?php
// send_email_pdf.php

// Include Composer autoloader
require 'vendor/autoload.php';

// Import PHPMailer and mPDF classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

// Set response header
header('Content-Type: application/json');

// Increase execution time and memory limit
set_time_limit(300); // 5 minutes
ini_set('memory_limit', '512M');

// Function to log errors
function logError($message) {
    $logFile = 'email_error.log';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get form data
        $recipientEmail = $_POST['recipient_email'] ?? '';
        $smtpHost = $_POST['smtp_host'] ?? '';
        $smtpPort = $_POST['smtp_port'] ?? '';
        $smtpUsername = $_POST['smtp_username'] ?? '';
        $smtpPassword = $_POST['smtp_password'] ?? '';
        $fromEmail = $_POST['from_email'] ?? '';
        $fromName = $_POST['from_name'] ?? '';
        $doctorName = $_POST['doctor_name'] ?? '';
        $patientName = $_POST['patient_name'] ?? '';
        $patientAge = $_POST['patient_age'] ?? '';
        $prescriptionHTML = $_POST['prescription_html'] ?? '';

        // Validate required fields
        if (empty($recipientEmail) || empty($smtpHost) || empty($smtpPort) || 
            empty($smtpUsername) || empty($smtpPassword) || empty($fromEmail) || empty($fromName) || empty($prescriptionHTML)) {
            throw new Exception('All fields are required');
        }

        // Validate email addresses
        if (!filter_var($recipientEmail, FILTER_VALIDATE_EMAIL) || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Invalid email address');
        }

        // Create a safe filename
        $doctorNameSafe = preg_replace('/[^A-Za-z0-9\-]/', '_', $doctorName);
        $patientNameSafe = preg_replace('/[^A-Za-z0-9\-]/', '_', $patientName);
        $patientAgeSafe = preg_replace('/[^A-Za-z0-9\-]/', '_', $patientAge);
        
        // Build the filename
        $filenameParts = [];
        if (!empty($doctorNameSafe)) {
            $filenameParts[] = $doctorNameSafe;
        }
        if (!empty($patientNameSafe)) {
            $filenameParts[] = $patientNameSafe;
        }
        if (!empty($patientAgeSafe)) {
            $filenameParts[] = $patientAgeSafe . 'y';
        }
        
        $filename = implode('_', $filenameParts);
        if (empty($filename)) {
            $filename = 'prescription';
        }
        $filename .= '.pdf';

        // Extract the prescription container content using DOMDocument
        $dom = new DOMDocument();
        
        // Suppress warnings for malformed HTML
        libxml_use_internal_errors(true);
        
        // Load HTML
        $dom->loadHTML($prescriptionHTML);
        
        // Clear errors
        libxml_clear_errors();
        
        // Find the prescription container
        $xpath = new DOMXPath($dom);
        $containers = $xpath->query('//div[contains(@class, "prescription-container")]');
        
        if ($containers->length === 0) {
            throw new Exception('Could not find prescription container');
        }
        
        $container = $containers->item(0);
        
        // Create a new document with just the container content
        $newDoc = new DOMDocument();
        
        // Import the container node
        $importedNode = $newDoc->importNode($container, true);
        $newDoc->appendChild($importedNode);
        
        // Get the HTML content
        $content = $newDoc->saveHTML();
        
        // Clean up the HTML content
        $content = cleanHTMLForPDF($content);
        
        // Create a simple HTML structure with proper styling
        $simpleHTML = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Medical Prescription</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: #000;
            margin: 0;
            padding: 0;
            background-color: white;
        }
        .prescription-container {
            width: 210mm;
            min-height: 297mm;
            padding: 30mm 10mm 15mm 10mm;
            box-sizing: border-box;
            position: relative;
            display: flex;
            flex-direction: column;
            background-color: white;
        }
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 8px;
        }
        .patient-info {
            position: relative;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #ccc;
            height: 40px;
            display: flex;
            align-items: center;
        }
        .content {
            display: flex;
            flex-grow: 1;
            margin-bottom: 15px;
        }
        .left-column {
            width: 30%;
            padding-right: 15px;
            border-right: 1px solid #ccc;
        }
        .right-column {
            width: 70%;
            padding-left: 45px;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .section {
            margin-bottom: 12px;
        }
        .section-title {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
            font-size: 15px;
        }
        .bullet-list {
            list-style-type: disc;
            padding-left: 20px;
            margin: 5px 0;
        }
        .bullet-list li {
            margin-bottom: 3px;
        }
        .medication-item {
            margin-bottom: 8px;
            display: flex;
            align-items: flex-start;
        }
        .medication-number {
            margin-right: 5px;
            font-weight: bold;
            margin-top: 3px;
        }
        .medication-details {
            flex: 1;
        }
        .medication-name {
            font-weight: bold;
        }
        .medication-dosage {
            font-size: 12px;
        }
        .signature {
            text-align: right;
            position: absolute;
            right: 20px;
            bottom: 120px;
        }
        .qr-section {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            position: absolute;
            bottom: 20px;
            left: 0;
            width: 100%;
        }
        .powered-by {
            text-align: center;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
</head>
<body>' . $content . '</body>
</html>';

        // Configure mPDF with basic settings
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 5,
            'margin_right' => 5,
            'margin_top' => 10,
            'margin_bottom' => 2,
            'tempDir' => __DIR__ . '/tmp',
            'default_font' => 'Arial',
            'allow_output_buffering' => true,
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'shrink_tables_to_fit' => 1,
            'use_kwt' => true,
        ]);

        // Write HTML to PDF
        $mpdf->WriteHTML($simpleHTML);
        
        // Get the PDF content as a string
        $pdfContent = $mpdf->Output('', Destination::STRING_RETURN);

        // Create a new PHPMailer instance
        $mail = new PHPMailer(true);

        // Server settings
        $mail->isSMTP();
        $mail->Host = $smtpHost;
        $mail->Port = $smtpPort;

        // Determine encryption based on port
        if ($smtpPort == '465') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL
        } elseif ($smtpPort == '587') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS
        } else {
            $mail->SMTPSecure = ''; // None
        }

        $mail->SMTPAuth = true;
        $mail->Username = $smtpUsername;
        $mail->Password = $smtpPassword;

        // Recipients
        $mail->setFrom($fromEmail, $fromName);
        $mail->addAddress($recipientEmail);

        // Create email subject based on doctor name, patient name, and age
        $subject = 'Medical Prescription';
        if (!empty($doctorName)) {
            $subject .= ' - ' . $doctorName;
        }
        if (!empty($patientName)) {
            $subject .= ' - Patient: ' . $patientName;
            if (!empty($patientAge)) {
                $subject .= ' (' . $patientAge . ' years)';
            }
        }

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = 'Please find the attached medical prescription.';
        $mail->AltBody = 'Please find the attached medical prescription.';

        // Attach the PDF with custom filename
        $mail->addStringAttachment($pdfContent, $filename, 'base64', 'application/pdf');

        // Send the email
        $mail->send();

        echo json_encode(['success' => true, 'message' => 'Email sent successfully']);
    } catch (Exception $e) {
        // Log the error
        logError("Email sending failed: " . $e->getMessage());

        // Return the error message
        echo json_encode(['success' => false, 'message' => 'Email could not be sent. Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

// Function to clean HTML for PDF generation
function cleanHTMLForPDF($html) {
    // Create a DOMDocument to properly parse the HTML
    $dom = new DOMDocument();
    
    // Suppress warnings for malformed HTML
    libxml_use_internal_errors(true);
    
    // Load HTML without the XML declaration
    $dom->loadHTML('' . $html);
    
    // Clear errors
    libxml_clear_errors();
    
    // Remove elements we don't want
    $xpath = new DOMXPath($dom);
    
    // Remove elements with specific classes
    $elementsToRemove = [
        '//div[contains(@class, "drug-info-panel")]',
        '//div[contains(@class, "email-section")]',
        '//div[@id="emailSettingsModal"]',
        '//button',
        '//input',
        '//select',
        '//textarea',
        '//div[contains(@class, "patient-field-handle")]',
        '//div[contains(@class, "signature-handle")]',
        '//div[contains(@class, "select2-container")]',
        '//div[contains(@class, "medication-second-row")]',
        '//button[contains(@class, "add-btn")]',
        '//button[contains(@class, "remove-btn")]',
        '//button[contains(@class, "print-btn")]',
        '//button[contains(@class, "clear-btn")]',
        '//button[contains(@class, "email-btn")]',
        '//button[contains(@class, "settings-btn")]'
    ];
    
    foreach ($elementsToRemove as $elementQuery) {
        $nodes = $xpath->query($elementQuery);
        foreach ($nodes as $node) {
            $node->parentNode->removeChild($node);
        }
    }
    
    // Process display elements
    $displayElements = [
        '//span[contains(@class, "patient-display")]',
        '//span[contains(@class, "doctor-display")]',
        '//span[contains(@class, "select-value")]',
        '//span[contains(@class, "finding-type-display")]',
        '//span[contains(@class, "finding-value-display")]',
        '//div[contains(@class, "medication-name-display")]',
        '//div[contains(@class, "medication-print-details")]'
    ];
    
    foreach ($displayElements as $elementQuery) {
        $nodes = $xpath->query($elementQuery);
        foreach ($nodes as $node) {
            // Create a text node with the content
            $textNode = $dom->createTextNode($node->textContent);
            // Replace the element with its text content
            $node->parentNode->replaceChild($textNode, $node);
        }
    }
    
    // Remove empty elements
    $emptyElements = $xpath->query('//span[not(node())] | //div[not(node())]');
    foreach ($emptyElements as $element) {
        $element->parentNode->removeChild($element);
    }
    
    // Save the cleaned HTML
    $cleanedHTML = $dom->saveHTML();
    
    // Remove the XML declaration and body tags that might be added
    $cleanedHTML = preg_replace('/^<!DOCTYPE[^>]+>/', '', $cleanedHTML);
    $cleanedHTML = preg_replace('/<html><body>/', '', $cleanedHTML);
    $cleanedHTML = preg_replace('/<\/body><\/html>/', '', $cleanedHTML);
    $cleanedHTML = preg_replace('/<\?xml[^>]*\?>/', '', $cleanedHTML);
    $cleanedHTML = preg_replace('/<\?xml encoding="utf-8"\?>/', '', $cleanedHTML);
    
    return $cleanedHTML;
}
?>