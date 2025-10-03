<?php
// Set header to return JSON response
header('Content-Type: application/json');

// Check if this is a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get the email configuration data
 $emailHost = isset($_POST['host']) ? $_POST['host'] : '';
 $emailPort = isset($_POST['port']) ? $_POST['port'] : '';
 $emailUsername = isset($_POST['username']) ? $_POST['username'] : '';
 $emailPassword = isset($_POST['password']) ? $_POST['password'] : '';
 $emailFrom = isset($_POST['from']) ? $_POST['from'] : '';
 $emailFromName = isset($_POST['from_name']) ? $_POST['from_name'] : '';

// Validate required fields
if (empty($emailHost) || empty($emailPort) || empty($emailUsername) || 
    empty($emailPassword) || empty($emailFrom) || empty($emailFromName)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

// Load the existing XML file
 $xmlFile = 'email_conf.xml';
if (!file_exists($xmlFile)) {
    // If file doesn't exist, create a new one
    $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><config></config>');
    $emailNode = $xml->addChild('email');
} else {
    // Load existing XML
    $xml = simplexml_load_file($xmlFile);
    if ($xml === false) {
        echo json_encode(['success' => false, 'message' => 'Failed to load existing configuration']);
        exit;
    }
    
    // Check if email node exists, if not create it
    if (!isset($xml->email)) {
        $emailNode = $xml->addChild('email');
    } else {
        $emailNode = $xml->email;
    }
}

// Update or create each child node
if (!isset($emailNode->host)) {
    $emailNode->addChild('host', $emailHost);
} else {
    $emailNode->host = $emailHost;
}

if (!isset($emailNode->port)) {
    $emailNode->addChild('port', $emailPort);
} else {
    $emailNode->port = $emailPort;
}

if (!isset($emailNode->username)) {
    $emailNode->addChild('username', $emailUsername);
} else {
    $emailNode->username = $emailUsername;
}

if (!isset($emailNode->password)) {
    $emailNode->addChild('password', $emailPassword);
} else {
    $emailNode->password = $emailPassword;
}

if (!isset($emailNode->from)) {
    $emailNode->addChild('from', $emailFrom);
} else {
    $emailNode->from = $emailFrom;
}

if (!isset($emailNode->from_name)) {
    $emailNode->addChild('from_name', $emailFromName);
} else {
    $emailNode->from_name = $emailFromName;
}

// Save to file with proper formatting
 $result = $xml->asXML($xmlFile);

if ($result === false) {
    echo json_encode(['success' => false, 'message' => 'Failed to save configuration to file']);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Configuration saved successfully']);
?>