<?php
// diagnostic.php
echo "<h1>PHP Environment Diagnostic</h1>";

// Check PHP version
echo "<h2>PHP Version</h2>";
echo "PHP Version: " . phpversion() . "<br>";

// Check required extensions
echo "<h2>Required Extensions</h2>";
 $extensions = [
    'openssl' => 'OpenSSL (for secure connections)',
    'mbstring' => 'Multibyte String (for UTF-8 support)',
    'gd' => 'GD (for image processing in PDF generation)',
    'xml' => 'XML (for parsing configuration files)'
];

foreach ($extensions as $ext => $description) {
    $status = extension_loaded($ext) ? '✓ Installed' : '✗ Not Installed';
    echo "$ext: $status - $description<br>";
}

// Check PHPMailer
echo "<h2>PHPMailer</h2>";
if (file_exists('PHPMailer/src/PHPMailer.php')) {
    echo "✓ PHPMailer files found<br>";
    try {
        require_once 'PHPMailer/src/PHPMailer.php';
        echo "✓ PHPMailer loaded successfully<br>";
    } catch (Exception $e) {
        echo "✗ Error loading PHPMailer: " . $e->getMessage() . "<br>";
    }
} else {
    echo "✗ PHPMailer files not found<br>";
}

// Check mPDF
echo "<h2>mPDF</h2>";
if (file_exists('vendor/autoload.php')) {
    echo "✓ Composer autoloader found<br>";
    try {
        require_once 'vendor/autoload.php';
        if (class_exists('Mpdf\Mpdf')) {
            echo "✓ mPDF loaded via Composer<br>";
        } else {
            echo "✗ mPDF class not found via Composer<br>";
        }
    } catch (Exception $e) {
        echo "✗ Error loading Composer autoloader: " . $e->getMessage() . "<br>";
    }
} elseif (file_exists('MPDF/src/Mpdf.php')) {
    echo "✓ mPDF files found (manual installation)<br>";
    try {
        require_once 'MPDF/src/Mpdf.php';
        echo "✓ mPDF loaded successfully (manual installation)<br>";
    } catch (Exception $e) {
        echo "✗ Error loading mPDF: " . $e->getMessage() . "<br>";
    }
} else {
    echo "✗ mPDF files not found<br>";
}

// Check file permissions
echo "<h2>File Permissions</h2>";
 $logFile = 'email_error.log';
if (file_exists($logFile)) {
    if (is_writable($logFile)) {
        echo "✓ Log file is writable<br>";
    } else {
        echo "✗ Log file is not writable<br>";
    }
} else {
    echo "ℹ Log file does not exist (will be created when needed)<br>";
}

// Check email configuration
echo "<h2>Email Configuration</h2>";
if (file_exists('email_conf.xml')) {
    echo "✓ Email configuration file found<br>";
    $emailConfig = simplexml_load_file('email_conf.xml');
    echo "Host: " . $emailConfig->email->host . "<br>";
    echo "Port: " . $emailConfig->email->port . "<br>";
    echo "Username: " . $emailConfig->email->username . "<br>";
} else {
    echo "✗ Email configuration file not found<br>";
}

if (file_exists('recipient_email.xml')) {
    echo "✓ Recipient email configuration file found<br>";
    $recipientConfig = simplexml_load_file('recipient_email.xml');
    echo "Recipient: " . $recipientConfig->recipient . "<br>";
} else {
    echo "✗ Recipient email configuration file not found<br>";
}
?>