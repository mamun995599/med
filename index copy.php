<?php
// Set header to display as HTML
header('Content-Type: text/html; charset=utf-8');

// Read email configuration from XML
$emailConfig = simplexml_load_file('email_conf.xml');
$emailHost = $emailConfig->email->host;
$emailPort = $emailConfig->email->port;
$emailUsername = $emailConfig->email->username;
$emailPassword = $emailConfig->email->password;
$emailFrom = $emailConfig->email->from;
$emailFromName = $emailConfig->email->from_name;

// Read recipient email from XML
$recipientEmailXml = simplexml_load_file('recipient_email.xml');
$recipientEmails = [];
foreach ($recipientEmailXml->recipient as $recipient) {
    $recipientEmails[] = (string)$recipient;
}
$recipientEmail = !empty($recipientEmails) ? $recipientEmails[0] : '';
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Prescription</title>
    <!-- Include Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme/dist/select2-bootstrap4.min.css" rel="stylesheet" />
    <!-- Include Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Include Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Include html2canvas library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        @page {
            size: A4;
            margin: 0;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: #000;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        
        .main-container {
            display: flex;
            flex-direction: row;
            max-width: 100%;
            margin: 0 auto;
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
            margin: 20px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 8px;
        }
        
        .logo {
            font-weight: bold;
            font-size: 18px;
        }
        
        .header-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .print-btn, .clear-btn, .email-btn, .settings-btn {
            color: white;
            border: none;
            padding: 5px 10px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            cursor: pointer;
            border-radius: 4px;
        }
        
        .print-btn {
            background-color: #2196F3;
        }
        
        .clear-btn {
            background-color: #f44336;
        }
        
        .email-btn {
            background-color: #4CAF50;
        }
        
        .settings-btn {
            background-color: #6c757d;
        }
        
        .patient-info {
            position: relative;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #ccc;
            height: 40px;
        }
        
        .patient-field {
            position: absolute;
            cursor: move;
            background-color: rgba(255, 255, 255, 0.7);
            padding: 2px;
            border-radius: 3px;
        }
        
        .patient-field.dragging {
            opacity: 0.7;
            z-index: 1000;
        }
        
        .patient-field-handle {
            position: absolute;
            top: 0;
            right: 0;
            width: 16px;
            height: 16px;
            background-color: #ccc;
            cursor: move;
            border-radius: 0 3px 0 3px;
        }
        
        .patient-display {
            display: none;
            font-weight: bold;
        }
        
        .doctor-display {
            display: none;
            font-weight: bold;
        }
        
        .content {
            display: flex;
            flex-grow: 1;
            margin-bottom: 15px;
            position: relative;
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
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .medication-item:hover {
            background-color: #f8f9fa;
            border-radius: 4px;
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
            margin-left: 5px;
            font-size: 12px;
        }
        
        .footer {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            padding-top: 15px;
        }
        
        .signature {
            text-align: right;
            position: absolute;
            cursor: move;
            background-color: rgba(255, 255, 255, 0.7);
            padding: 5px;
            border-radius: 3px;
        }
        
        .signature.dragging {
            opacity: 0.7;
            z-index: 1000;
        }
        
        .signature-handle {
            position: absolute;
            top: 0;
            right: 0;
            width: 16px;
            height: 16px;
            background-color: #ccc;
            cursor: move;
            border-radius: 0 3px 0 3px;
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
        
        /* Drug Information Panel */
        .drug-info-panel {
            width: 350px;
            margin: 20px 20px 20px 0;
            padding: 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            display: none;
            flex-direction: column;
            max-height: calc(100vh - 40px);
        }
        
        .drug-info-header {
            background-color: #0d6efd;
            color: white;
            padding: 15px;
            border-radius: 8px 8px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .drug-info-content {
            flex-grow: 1;
            overflow-y: auto;
            padding: 20px;
        }
        
        .drug-info-section {
            margin-bottom: 20px;
        }
        
        .drug-info-title {
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 8px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
            font-size: 16px;
        }
        
        .drug-info-text {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            border-left: 3px solid #0d6efd;
            font-size: 14px;
        }
        
        .drug-basic-info {
            background-color: #e9f5ff;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .drug-basic-info-row {
            display: flex;
            margin-bottom: 8px;
        }
        
        .drug-basic-info-label {
            font-weight: bold;
            width: 140px;
            color: #495057;
        }
        
        .drug-basic-info-value {
            flex: 1;
        }
        
        .close-btn {
            background: none;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            padding: 0;
            line-height: 1;
        }
        
        /* Email Section Styles */
        .email-section {
            width: 210mm;
            margin: 20px;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            display: none;
        }
        
        .email-config {
            margin-top: 15px;
        }
        
        .email-config-row {
            display: flex;
            gap: 15px;
            margin-bottom: 10px;
        }
        
        .form-group {
            flex: 1;
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-control {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .btn-primary {
            background-color: #0d6efd;
            color: white;
        }
        
        .btn-success {
            background-color: #198754;
            color: white;
        }
        
        .btn-info {
            background-color: #0dcaf0;
            color: white;
        }
        
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1050;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            overflow: auto;
        }
        
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 50%;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .modal-title {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 500;
        }
        
        .close {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
        }
        
        .modal-body {
            margin-bottom: 15px;
        }
        
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            padding-top: 10px;
            border-top: 1px solid #eee;
        }
        
        /* Recipient email dropdown */
        .recipient-email-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .recipient-email-container label {
            margin-bottom: 0;
            font-weight: normal;
        }
        
        .recipient-email-select {
            width: 250px;
        }
        
        /* Doctor name field styles */
        .doctor-name-select {
            width: 200px;
            border: 1px solid #ccc;
            padding: 3px;
            font-family: inherit;
            font-size: inherit;
        }
        
        /* Dynamic elements styles */
        .add-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 4px 8px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 12px;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 4px;
        }
        
        .remove-btn {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 2px 5px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 10px;
            margin-left: 5px;
            cursor: pointer;
            border-radius: 3px;
        }
        
        .input-field {
            width: 100%;
            border: 1px solid #ccc;
            padding: 3px;
            margin-bottom: 3px;
            font-family: inherit;
            font-size: inherit;
        }
        
        .textarea-field {
            width: 100%;
            border: 1px solid #ccc;
            padding: 3px;
            margin-bottom: 3px;
            font-family: inherit;
            font-size: inherit;
            resize: vertical;
            min-height: 60px;
        }
        
        .medication-inputs {
            display: flex;
            flex-direction: column;
        }
        
        .medication-second-row {
            display: flex;
            margin-top: 3px;
            gap: 5px;
        }
        
        .medication-second-row select, .medication-second-row input {
            padding: 3px;
            border: 1px solid #ccc;
            font-family: inherit;
            font-size: inherit;
        }
        
        .medication-name-input {
            font-weight: bold;
            width: 100%;
        }
        
        .dosage-select {
            flex: 0.8;
            min-width: 80px;
        }
        
        .duration-input {
            flex: 2;
            min-width: 120px;
        }
        
        .instruction-select {
            flex: 1.2;
            min-width: 100px;
        }
        
        .patient-input {
            border: 1px solid #ccc;
            padding: 3px;
            font-family: inherit;
            font-size: inherit;
            width: 100%;
        }
        
        /* Select2 styling */
        .select2-container {
            width: 100% !important;
        }
        
        .select2-container--bootstrap4 .select2-selection--single {
            height: auto;
            padding: 3px;
            border: 1px solid #ccc;
        }
        
        .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
            padding-left: 0;
            line-height: normal;
        }
        
        .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
            height: 100%;
        }
        
        /* Findings section styling */
        .finding-item {
            margin-bottom: 3px;
            padding: 0;
            background-color: transparent;
            border: none;
            border-radius: 0;
        }
        
        .finding-fields {
            display: flex;
            align-items: center;
        }
        
        /* Loading spinner */
        .loading {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .spinner-border {
            width: 1.5rem;
            height: 1.5rem;
            margin-right: 10px;
        }
        
        /* Print styles */
        @media print {
            .add-btn, .remove-btn, .print-btn, .clear-btn, .email-btn, .settings-btn, .email-section {
                display: none !important;
            }
            
            .empty-section {
                display: none !important;
            }
            
            .prescription-container {
                width: 100%;
                padding: 20mm 10mm 15mm 10mm;
                margin: 0;
                box-shadow: none;
            }
            
            /* Hide borders of all input and textarea elements in print */
            input, textarea, select {
                border: none !important;
                background: transparent !important;
                display: none !important;
            }
            
            /* Maintain absolute positioning in print but remove visual aids */
            .patient-field, .signature {
                position: absolute !important;
                background: transparent !important;
                cursor: default !important;
            }
            
            .patient-field-handle, .signature-handle {
                display: none !important;
            }
            
            /* Ensure patient info container maintains its structure in print */
            .patient-info {
                height: 40px !important;
                position: relative !important;
            }
            
            /* Ensure right column maintains relative positioning for signature */
            .right-column {
                position: relative !important;
            }
            
            /* Hide Select2 elements in print */
            .select2-container {
                display: none !important;
            }
            
            /* Show the actual medication name in print */
            .medication-name-display {
                display: inline !important;
                font-weight: bold;
            }
            
            /* Hide drug info panel in print */
            .drug-info-panel {
                display: none !important;
            }
            
            /* Hide main container flex in print */
            .main-container {
                display: block !important;
            }
            
            /* Remove hover effect in print */
            .medication-item {
                background-color: transparent !important;
            }
            
            /* Print findings properly */
            .finding-item {
                page-break-inside: avoid;
            }
            
            /* Show selected values for all Select2 elements */
            .bullet-list li {
                position: relative;
            }
            
            .bullet-list li .select-value {
                display: inline !important;
                font-weight: normal;
            }
            
            /* Show finding values in print */
            .finding-fields .finding-type-display {
                display: inline !important;
                font-weight: normal;
            }
            
            .finding-fields .finding-value-display {
                display: inline !important;
            }
            
            /* Show medication details in print */
            .medication-print-details {
                display: inline !important;
                font-size: 12px;
            }
            
            /* Hide placeholder text in print */
            .select2-selection__placeholder {
                display: none !important;
            }
            
            /* Hide medication second row inputs in print */
            .medication-second-row {
                display: none !important;
            }
            
            /* Show patient display values in print with bold text */
            .patient-display {
                display: inline !important;
                font-weight: bold;
            }
            
            /* Show doctor display value in print with bold text */
            .doctor-display {
                display: inline !important;
                font-weight: bold;
            }
            
            /* Hide empty instruction display in print */
            .instruction-display:empty {
                display: none !important;
            }
        }
        
        /* Hidden display elements for printing */
        .select-value, .finding-type-display, .finding-value-display {
            display: none;
        }
        
        .medication-print-details {
            display: none;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="prescription-container">
            <div class="header">
                <div class="logo"></div>
                <div class="header-buttons">
                    <button class="clear-btn" onclick="clearForm()">Clear Form</button>
                    <button class="print-btn" onclick="printPrescription()">Print</button>
                    <div class="recipient-email-container">
                        <label for="recipient-email-select"></label>
                        <select id="recipient-email-select" class="recipient-email-select form-control"></select>
                    </div>
                    <button class="email-btn" onclick="sendEmail()">Send Email</button>
                    <button class="settings-btn" onclick="openEmailSettingsModal()">
                        <i class="fas fa-cog"></i>
                    </button>
                </div>
            </div>
            
            <div class="patient-info" id="patient-info-container">
                <div class="patient-field" id="patient-name-field" style="left: 0px; top: 0px;">
                    <input type="text" class="patient-input" id="patient-name" placeholder="Patient Name">
                    <span class="patient-display" id="patient-name-display"></span>
                    <div class="patient-field-handle"></div>
                </div>
                <div class="patient-field" id="patient-age-field" style="left: 200px; top: 0px;">
                    <input type="text" class="patient-input" id="patient-age" placeholder="Age" style="width: 50px;">
                    <span class="patient-display" id="patient-age-display"></span>
                    <div class="patient-field-handle"></div>
                </div>
                <div class="patient-field" id="patient-date-field" style="left: 300px; top: 0px;">
                    <input type="date" class="patient-input" id="prescription-date">
                    <span class="patient-display" id="prescription-date-display"></span>
                    <div class="patient-field-handle"></div>
                </div>
            </div>
            
            <div class="content">
                <div class="left-column">
                    <div class="section" id="complaints-section">
                        <div class="section-title">COMPLAINTS</div>
                        <ul class="bullet-list" id="complaints-list">
                        </ul>
                        <button class="add-btn" onclick="addComplaint()">Add Complaint</button>
                    </div>
                    
                    <div class="section" id="history-section">
                        <div class="section-title">HISTORY</div>
                        <ul class="bullet-list" id="history-list">
                        </ul>
                        <button class="add-btn" onclick="addHistory()">Add History</button>
                    </div>
                    
                    <div class="section" id="findings-section">
                        <div class="section-title">FINDINGS</div>
                        <ul class="bullet-list" id="findings-list">
                        </ul>
                        <button class="add-btn" onclick="addFinding()">Add Finding</button>
                    </div>
                    
                    <div class="section" id="investigation-section">
                        <div class="section-title">INVESTIGATION</div>
                        <ul class="bullet-list" id="investigation-list">
                        </ul>
                        <button class="add-btn" onclick="addInvestigation()">Add Investigation</button>
                    </div>
                    
                    <div class="section" id="diagnosis-section">
                        <div class="section-title">DIAGNOSIS</div>
                        <ul class="bullet-list" id="diagnosis-list">
                        </ul>
                        <button class="add-btn" onclick="addDiagnosis()">Add Diagnosis</button>
                    </div>
                </div>
                
                <div class="right-column">
                    <div class="section" id="medication-section">
                        <div class="section-title">MEDICATION</div>
                        <div id="medication-list">
                        </div>
                        <button class="add-btn" onclick="addMedication()">Add Medication</button>
                    </div>
                    
                    <div class="section" id="advise-section">
                        <div class="section-title">ADVISE</div>
                        <ul class="bullet-list" id="advise-list">
                        </ul>
                        <button class="add-btn" onclick="addAdvise()">Add Advise</button>
                    </div>
                    
                    <div class="section" id="followup-section">
                        <div class="section-title">FOLLOW UP</div>
                        <ul class="bullet-list" id="followup-list">
                        </ul>
                        <button class="add-btn" onclick="addFollowUp()">Add Follow Up</button>
                    </div>
                    
                    <div class="signature" id="signature-field" style="right: 20px; bottom: 120px;">
                        <div>________</div>
                        <div>Signature</div>
                        <div class="signature-handle"></div>
                    </div>
                    
                    <div class="patient-field" id="doctor-name-field" style="right: 20px; bottom: 80px;">
                        <select id="doctor-name" class="doctor-name-select"></select>
                        <span class="doctor-display" id="doctor-name-display"></span>
                        <div class="patient-field-handle"></div>
                    </div>
                </div>
            </div>
            
            <div class="footer">
                <div></div>
            </div>
            
            <div class="qr-section">
                <div>অ্যাপে প্রেসক্রিপশন পেতে QR কোড স্ক্যান করুন</div>
                <div>[QR Code Placeholder]</div>
                <div class="powered-by">Powered By MicroClinic</div>
            </div>
        </div>
        
        <!-- Drug Information Panel -->
        <div class="drug-info-panel" id="drug-info-panel">
            <div class="drug-info-header">
                <h4 id="drug-info-title">Drug Information</h4>
                <button class="close-btn" onclick="closeDrugInfo()">&times;</button>
            </div>
            <div class="drug-info-content" id="drug-info-content">
                <!-- Drug information will be loaded here -->
            </div>
        </div>
    </div>

    <!-- Email Configuration Section -->
    <div class="email-section" id="emailSection">
        <div class="section-title">EMAIL PRESCRIPTION</div>
        <div class="email-config">
            <div class="email-config-row">
                <div class="form-group">
                    <label for="recipient-email">Recipient Email</label>
                    <input type="email" id="recipient-email" class="form-control" placeholder="Enter recipient email" value="<?= htmlspecialchars($recipientEmail) ?>">
                </div>
            </div>
            
            <div class="email-config-row">
                <div class="form-group">
                    <label for="email_host">SMTP Host</label>
                    <input type="text" name="email_host" id="email_host" class="form-control config-field" value="<?= htmlspecialchars($emailHost) ?>" />
                </div>
                <div class="form-group">
                    <label for="email_port">SMTP Port</label>
                    <input type="text" name="email_port" id="email_port" class="form-control config-field" value="<?= htmlspecialchars($emailPort) ?>" />
                </div>
            </div>
            
            <div class="email-config-row">
                <div class="form-group">
                    <label for="email_username">SMTP Username</label>
                    <input type="text" name="email_username" id="email_username" class="form-control config-field" value="<?= htmlspecialchars($emailUsername) ?>" />
                </div>
                <div class="form-group">
                    <label for="email_password">SMTP Password</label>
                    <input type="password" name="email_password" id="email_password" class="form-control config-field" value="<?= htmlspecialchars($emailPassword) ?>" />
                </div>
            </div>
            
            <div class="email-config-row">
                <div class="form-group">
                    <label for="email_from">From Email</label>
                    <input type="email" name="email_from" id="email_from" class="form-control config-field" value="<?= htmlspecialchars($emailFrom) ?>" />
                </div>
                <div class="form-group">
                    <label for="email_from_name">From Name</label>
                    <input type="text" name="email_from_name" id="email_from_name" class="form-control config-field" value="<?= htmlspecialchars($emailFromName) ?>" />
                </div>
            </div>
            
            <div class="email-config-row">
                <button class="btn btn-success" onclick="sendEmail()">Send Email</button>
                <button class="btn btn-primary" onclick="saveEmailConfig()">Save Configuration</button>
                <button class="btn btn-info" onclick="testEmailConfig()">Test Configuration</button>
            </div>
        </div>
    </div>
    
    <!-- Email Settings Modal -->
    <div id="emailSettingsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Email Settings</h2>
                <span class="close" onclick="closeEmailSettingsModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="email-config">
                    <div class="email-config-row">
                        <div class="form-group">
                            <label for="modal_email_host">SMTP Host</label>
                            <input type="text" name="modal_email_host" id="modal_email_host" class="form-control" />
                        </div>
                        <div class="form-group">
                            <label for="modal_email_port">SMTP Port</label>
                            <input type="text" name="modal_email_port" id="modal_email_port" class="form-control" />
                        </div>
                    </div>
                    
                    <div class="email-config-row">
                        <div class="form-group">
                            <label for="modal_email_username">SMTP Username</label>
                            <input type="text" name="modal_email_username" id="modal_email_username" class="form-control" />
                        </div>
                        <div class="form-group">
                            <label for="modal_email_password">SMTP Password</label>
                            <input type="password" name="modal_email_password" id="modal_email_password" class="form-control" />
                        </div>
                    </div>
                    
                    <div class="email-config-row">
                        <div class="form-group">
                            <label for="modal_email_from">From Email</label>
                            <input type="email" name="modal_email_from" id="modal_email_from" class="form-control" />
                        </div>
                        <div class="form-group">
                            <label for="modal_email_from_name">From Name</label>
                            <input type="text" name="modal_email_from_name" id="modal_email_from_name" class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" onclick="saveEmailConfigFromModal()">Save Configuration</button>
            </div>
        </div>
    </div>

    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Include Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Include Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        // Store email configuration from PHP
        const emailConfigFromPHP = {
            host: '<?= htmlspecialchars($emailHost) ?>',
            port: '<?= htmlspecialchars($emailPort) ?>',
            username: '<?= htmlspecialchars($emailUsername) ?>',
            password: '<?= htmlspecialchars($emailPassword) ?>',
            from: '<?= htmlspecialchars($emailFrom) ?>',
            from_name: '<?= htmlspecialchars($emailFromName) ?>'
        };
        
        // Store recipient emails from PHP
        const recipientEmailsFromPHP = [
            <?php 
            foreach ($recipientEmails as $email) {
                echo "{ id: '" . addslashes($email) . "', text: '" . addslashes($email) . "' },";
            }
            ?>
        ];
        
        let medicationCount = 0;
        let selectedDrugId = null;
        
        // Set today's date as default
        document.getElementById('prescription-date').valueAsDate = new Date();
        
        // Add event listeners for patient input fields
        document.getElementById('patient-name').addEventListener('input', function() {
            document.getElementById('patient-name-display').textContent = this.value;
        });
        
        document.getElementById('patient-age').addEventListener('input', function() {
            document.getElementById('patient-age-display').textContent = this.value;
        });
        
        document.getElementById('prescription-date').addEventListener('change', function() {
            const date = new Date(this.value);
            const formattedDate = date.toLocaleDateString('en-GB', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });
            document.getElementById('prescription-date-display').textContent = formattedDate;
        });
        
        // Initialize date display
        const date = new Date(document.getElementById('prescription-date').value);
        const formattedDate = date.toLocaleDateString('en-GB', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        });
        document.getElementById('prescription-date-display').textContent = formattedDate;
        
        // Function to load XML data
        function loadXMLData(xmlFile, tagName) {
            const result = [];
            $.ajax({
                url: xmlFile,
                dataType: 'xml',
                async: false,
                success: function(xml) {
                    $(xml).find(tagName).each(function() {
                        result.push({
                            id: $(this).text(),
                            text: $(this).text()
                        });
                    });
                }
            });
            return result;
        }
        
        // Initialize recipient email dropdown
        function initializeRecipientEmailDropdown() {
            $('#recipient-email-select').select2({
                data: recipientEmailsFromPHP,
                tags: true,
                placeholder: 'Select or enter email',
                allowClear: true,
                width: '250px'
            });
            
            // Load saved recipient email if exists
            const savedRecipientEmail = localStorage.getItem('recipientEmail');
            if (savedRecipientEmail) {
                $('#recipient-email-select').val(savedRecipientEmail).trigger('change');
            }
            
            // Save selected email when changed
            $('#recipient-email-select').on('change', function() {
                const selectedEmail = $(this).val();
                if (selectedEmail) {
                    localStorage.setItem('recipientEmail', selectedEmail);
                }
            });
        }
        
        // Initialize doctor name dropdown
        function initializeDoctorNameDropdown() {
            const doctorsData = loadXMLData('doctor_list.xml', 'doctor');
            
            $('#doctor-name').select2({
                data: doctorsData,
                tags: true,
                placeholder: 'Select or enter doctor name',
                allowClear: true,
                width: '200px'
            });
            
            // Load saved doctor name if exists
            const savedDoctorName = localStorage.getItem('doctorName');
            if (savedDoctorName) {
                $('#doctor-name').val(savedDoctorName).trigger('change');
            }
            
            // Update display value when selection changes
            $('#doctor-name').on('change', function() {
                const selectedValue = $(this).select2('data')[0]?.text || '';
                $('#doctor-name-display').text(selectedValue);
                
                // Save to localStorage
                if (selectedValue) {
                    localStorage.setItem('doctorName', selectedValue);
                }
            });
        }
        
        // Open email settings modal
        function openEmailSettingsModal() {
            // Load current email configuration from PHP variables
            document.getElementById('modal_email_host').value = emailConfigFromPHP.host;
            document.getElementById('modal_email_port').value = emailConfigFromPHP.port;
            document.getElementById('modal_email_username').value = emailConfigFromPHP.username;
            document.getElementById('modal_email_password').value = emailConfigFromPHP.password;
            document.getElementById('modal_email_from').value = emailConfigFromPHP.from;
            document.getElementById('modal_email_from_name').value = emailConfigFromPHP.from_name;
            
            // Show the modal
            document.getElementById('emailSettingsModal').style.display = 'block';
        }
        
        // Close email settings modal
        function closeEmailSettingsModal() {
            document.getElementById('emailSettingsModal').style.display = 'none';
        }
        
        // Save email configuration from modal
        function saveEmailConfigFromModal() {
            const emailConfig = {
                host: document.getElementById('modal_email_host').value,
                port: document.getElementById('modal_email_port').value,
                username: document.getElementById('modal_email_username').value,
                password: document.getElementById('modal_email_password').value,
                from: document.getElementById('modal_email_from').value,
                from_name: document.getElementById('modal_email_from_name').value
            };
            
            // Save to localStorage
            localStorage.setItem('emailConfig', JSON.stringify(emailConfig));
            
            // Update the main email configuration fields
            document.getElementById('email_host').value = emailConfig.host;
            document.getElementById('email_port').value = emailConfig.port;
            document.getElementById('email_username').value = emailConfig.username;
            document.getElementById('email_password').value = emailConfig.password;
            document.getElementById('email_from').value = emailConfig.from;
            document.getElementById('email_from_name').value = emailConfig.from_name;
            
            // Send AJAX request to save to XML file
            $.ajax({
                url: 'save_email_config.php',
                type: 'POST',
                data: emailConfig,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Show success message
                        alert('Email configuration saved successfully!');
                        
                        // Update the global emailConfigFromPHP object
                        emailConfigFromPHP.host = emailConfig.host;
                        emailConfigFromPHP.port = emailConfig.port;
                        emailConfigFromPHP.username = emailConfig.username;
                        emailConfigFromPHP.password = emailConfig.password;
                        emailConfigFromPHP.from = emailConfig.from;
                        emailConfigFromPHP.from_name = emailConfig.from_name;
                    } else {
                        alert('Failed to save email configuration: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    let errorMessage = 'An error occurred while saving the email configuration. Please try again.';
                    
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.message) {
                            errorMessage = 'Failed to save: ' + response.message;
                        }
                    } catch (e) {
                        console.error('AJAX Error:', xhr.responseText);
                    }
                    
                    alert(errorMessage);
                }
            });
            
            // Close the modal
            closeEmailSettingsModal();
        }
        
        // Save email configuration
        function saveEmailConfig() {
            const emailConfig = {
                host: document.getElementById('email_host').value,
                port: document.getElementById('email_port').value,
                username: document.getElementById('email_username').value,
                password: document.getElementById('email_password').value,
                from: document.getElementById('email_from').value,
                from_name: document.getElementById('email_from_name').value
            };
            
            // Save to localStorage
            localStorage.setItem('emailConfig', JSON.stringify(emailConfig));
            
            // Send AJAX request to save to XML file
            $.ajax({
                url: 'save_email_config.php',
                type: 'POST',
                data: emailConfig,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Show success message
                        alert('Email configuration saved successfully!');
                        
                        // Update the global emailConfigFromPHP object
                        emailConfigFromPHP.host = emailConfig.host;
                        emailConfigFromPHP.port = emailConfig.port;
                        emailConfigFromPHP.username = emailConfig.username;
                        emailConfigFromPHP.password = emailConfig.password;
                        emailConfigFromPHP.from = emailConfig.from;
                        emailConfigFromPHP.from_name = emailConfig.from_name;
                    } else {
                        alert('Failed to save email configuration: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    let errorMessage = 'An error occurred while saving the email configuration. Please try again.';
                    
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.message) {
                            errorMessage = 'Failed to save: ' + response.message;
                        }
                    } catch (e) {
                        console.error('AJAX Error:', xhr.responseText);
                    }
                    
                    alert(errorMessage);
                }
            });
        }
        
        // Test email configuration
        function testEmailConfig() {
            const smtpHost = document.getElementById('email_host').value;
            const smtpPort = document.getElementById('email_port').value;
            const smtpUsername = document.getElementById('email_username').value;
            const smtpPassword = document.getElementById('email_password').value;
            const fromEmail = document.getElementById('email_from').value;
            const fromName = document.getElementById('email_from_name').value;
            
            // Validate required fields
            if (!smtpHost || !smtpPort || !smtpUsername || !smtpPassword || !fromEmail || !fromName) {
                alert('Please fill in all email configuration fields');
                return;
            }
            
            // Show loading indicator
            const testButton = event.target;
            const originalText = testButton.textContent;
            testButton.textContent = 'Testing...';
            testButton.disabled = true;
            
            // Send AJAX request to test email configuration
            $.ajax({
                url: 'test_email.php',
                type: 'POST',
                data: {
                    smtp_host: smtpHost,
                    smtp_port: smtpPort,
                    smtp_username: smtpUsername,
                    smtp_password: smtpPassword,
                    from_email: fromEmail,
                    from_name: fromName,
                    test_email: fromEmail
                },
                dataType: 'json',
                success: function(response) {
                    // Restore button state
                    testButton.textContent = originalText;
                    testButton.disabled = false;
                    
                    if (response.success) {
                        alert('Email configuration test successful!');
                    } else {
                        alert('Email configuration test failed: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    // Restore button state
                    testButton.textContent = originalText;
                    testButton.disabled = false;
                    
                    let errorMessage = 'An error occurred while testing the email configuration. Please try again.';
                    
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.message) {
                            errorMessage = 'Test failed: ' + response.message;
                        }
                    } catch (e) {
                        console.error('AJAX Error:', xhr.responseText);
                    }
                    
                    alert(errorMessage);
                }
            });
        }
        
        // Send email
        function sendEmail() {
            // Get recipient email from dropdown
            const recipientEmail = $('#recipient-email-select').val();
            
            // Validate recipient email
            if (!recipientEmail) {
                alert('Please select or enter a recipient email');
                return;
            }
            
            const smtpHost = document.getElementById('email_host').value;
            const smtpPort = document.getElementById('email_port').value;
            const smtpUsername = document.getElementById('email_username').value;
            const smtpPassword = document.getElementById('email_password').value;
            const fromEmail = document.getElementById('email_from').value;
            const fromName = document.getElementById('email_from_name').value;
            
            // Validate required fields
            if (!smtpHost || !smtpPort || !smtpUsername || !smtpPassword || !fromEmail || !fromName) {
                alert('Please configure email settings first');
                openEmailSettingsModal();
                return;
            }
            
            // Get doctor name, patient name, and age for email subject
            const doctorName = $('#doctor-name').select2('data')[0]?.text || '';
            const patientName = document.getElementById('patient-name').value || '';
            const patientAge = document.getElementById('patient-age').value || '';
            
            // Store selected values before generating PDF
            storeSelectedValues();
            
            // Show loading indicator
            const emailButton = document.querySelector('.email-btn');
            const originalText = emailButton.textContent;
            emailButton.textContent = 'Generating PDF...';
            emailButton.disabled = true;
            
            // Create a hidden iframe to capture print output
            const iframe = document.createElement('iframe');
            iframe.style.position = 'absolute';
            iframe.style.left = '-9999px';
            document.body.appendChild(iframe);
            
            // Clone the prescription container
            const prescriptionContainer = document.querySelector('.prescription-container');
            const prescriptionClone = prescriptionContainer.cloneNode(true);
            
            // Process the clone to make it ready for printing
            processCloneForPDF(prescriptionClone);
            
            // Write the processed clone to the iframe
            const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
            iframeDoc.open();
            iframeDoc.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <title>Medical Prescription</title>
                    <style>
                        @page {
                            size: A4;
                            margin: 0;
                        }
                        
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
                            margin: 0;
                            box-shadow: none;
                        }
                        
                        /* Print styles */
                        .add-btn, .remove-btn, .print-btn, .clear-btn, .email-btn, .settings-btn, .email-section {
                            display: none !important;
                        }
                        
                        .empty-section {
                            display: none !important;
                        }
                        
                        input, textarea, select {
                            border: none !important;
                            background: transparent !important;
                            display: none !important;
                        }
                        
                        .patient-field, .signature {
                            position: absolute !important;
                            background: transparent !important;
                            cursor: default !important;
                        }
                        
                        .patient-field-handle, .signature-handle {
                            display: none !important;
                        }
                        
                        .patient-info {
                            height: 40px !important;
                            position: relative !important;
                        }
                        
                        .right-column {
                            position: relative !important;
                        }
                        
                        .select2-container {
                            display: none !important;
                        }
                        
                        .medication-name-display {
                            display: inline !important;
                            font-weight: bold;
                        }
                        
                        .drug-info-panel {
                            display: none !important;
                        }
                        
                        .main-container {
                            display: block !important;
                        }
                        
                        .medication-item {
                            background-color: transparent !important;
                        }
                        
                        .finding-item {
                            page-break-inside: avoid;
                        }
                        
                        .bullet-list li .select-value {
                            display: inline !important;
                            font-weight: normal;
                        }
                        
                        .finding-fields .finding-type-display {
                            display: inline !important;
                            font-weight: normal;
                        }
                        
                        .finding-fields .finding-value-display {
                            display: inline !important;
                        }
                        
                        .medication-print-details {
                            display: inline !important;
                            font-size: 12px;
                        }
                        
                        .medication-second-row {
                            display: none !important;
                        }
                        
                        .patient-display {
                            display: inline !important;
                            font-weight: bold;
                        }
                        
                        .doctor-display {
                            display: inline !important;
                            font-weight: bold;
                        }
                        
                        .instruction-display:empty {
                            display: none !important;
                        }
                    </style>
                </head>
                <body>
                    ${prescriptionClone.outerHTML}
                </body>
                </html>
            `);
            iframeDoc.close();
            
            // Use html2canvas to capture the iframe content as an image
            html2canvas(iframeDoc.body, {
                scale: 2, // Higher resolution
                logging: false,
                useCORS: true,
                allowTaint: true
            }).then(canvas => {
                // Convert canvas to blob
                canvas.toBlob(blob => {
                    // Create a FormData object to send the blob
                    const formData = new FormData();
                    formData.append('pdf_blob', blob, 'prescription.pdf');
                    formData.append('recipient_email', recipientEmail);
                    formData.append('smtp_host', smtpHost);
                    formData.append('smtp_port', smtpPort);
                    formData.append('smtp_username', smtpUsername);
                    formData.append('smtp_password', smtpPassword);
                    formData.append('from_email', fromEmail);
                    formData.append('from_name', fromName);
                    formData.append('doctor_name', doctorName);
                    formData.append('patient_name', patientName);
                    formData.append('patient_age', patientAge);
                    
                    // Remove the iframe
                    document.body.removeChild(iframe);
                    
                    // Send AJAX request to send email with PDF blob
                    $.ajax({
                        url: 'send_email_pdf.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        success: function(response) {
                            // Restore button state
                            emailButton.textContent = originalText;
                            emailButton.disabled = false;
                            
                            if (response.success) {
                                alert('Email sent successfully to ' + recipientEmail);
                            } else {
                                alert('Failed to send email: ' + response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            // Restore button state
                            emailButton.textContent = originalText;
                            emailButton.disabled = false;
                            
                            let errorMessage = 'An error occurred while sending the email. Please try again.';
                            
                            try {
                                const response = JSON.parse(xhr.responseText);
                                if (response.message) {
                                    errorMessage = 'Failed to send email: ' + response.message;
                                }
                            } catch (e) {
                                console.error('AJAX Error:', xhr.responseText);
                            }
                            
                            alert(errorMessage);
                        }
                    });
                }, 'application/pdf');
            }).catch(error => {
                console.error('Error generating PDF:', error);
                alert('Error generating PDF. Please try again.');
                
                // Restore button state
                emailButton.textContent = originalText;
                emailButton.disabled = false;
                
                // Remove the iframe
                document.body.removeChild(iframe);
            });
        }
        
        // Load email configuration from localStorage
        window.addEventListener('DOMContentLoaded', function() {
            // Initialize recipient email dropdown
            initializeRecipientEmailDropdown();
            
            // Initialize doctor name dropdown
            initializeDoctorNameDropdown();
            
            // Load email configuration
            const savedEmailConfig = localStorage.getItem('emailConfig');
            if (savedEmailConfig) {
                const emailConfig = JSON.parse(savedEmailConfig);
                document.getElementById('email_host').value = emailConfig.host || '';
                document.getElementById('email_port').value = emailConfig.port || '';
                document.getElementById('email_username').value = emailConfig.username || '';
                document.getElementById('email_password').value = emailConfig.password || '';
                document.getElementById('email_from').value = emailConfig.from || '';
                document.getElementById('email_from_name').value = emailConfig.from_name || '';
            }
        });
        
        // Make patient fields draggable
        function makeDraggable(element) {
            let pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
            let handle;
            
            // Determine if it's a patient field or signature
            if (element.classList.contains('patient-field')) {
                handle = element.querySelector('.patient-field-handle');
            } else if (element.classList.contains('signature')) {
                handle = element.querySelector('.signature-handle');
            }
            
            handle.onmousedown = dragMouseDown;
            
            function dragMouseDown(e) {
                e = e || window.event;
                e.preventDefault();
                
                // Get the mouse cursor position at startup
                pos3 = e.clientX;
                pos4 = e.clientY;
                
                // Add dragging class for visual feedback
                element.classList.add("dragging");
                
                document.onmouseup = closeDragElement;
                document.onmousemove = elementDrag;
            }
            
            function elementDrag(e) {
                e = e || window.event;
                e.preventDefault();
                
                // Calculate the new cursor position
                pos1 = pos3 - e.clientX;
                pos2 = pos4 - e.clientY;
                pos3 = e.clientX;
                pos4 = e.clientY;
                
                // Set the element's new position
                if (element.classList.contains('signature')) {
                    // For signature, we use right and bottom
                    const currentRight = parseInt(window.getComputedStyle(element).right, 10) || 0;
                    const currentBottom = parseInt(window.getComputedStyle(element).bottom, 10) || 0;
                    
                    element.style.right = (currentRight + pos1) + "px";
                    element.style.bottom = (currentBottom + pos2) + "px";
                } else {
                    // For patient fields, we use left and top
                    element.style.top = (element.offsetTop - pos2) + "px";
                    element.style.left = (element.offsetLeft - pos1) + "px";
                }
            }
            
            function closeDragElement() {
                // Stop moving when mouse button is released
                document.onmouseup = null;
                document.onmousemove = null;
                
                // Remove dragging class
                element.classList.remove("dragging");
                
                // Save the position
                saveElementPosition(element);
            }
        }
        
        // Save element position to localStorage
        function saveElementPosition(element) {
            const positions = JSON.parse(localStorage.getItem('draggablePositions')) || {};
            
            if (element.classList.contains('signature')) {
                positions['signature'] = {
                    right: element.style.right,
                    bottom: element.style.bottom
                };
            } else {
                positions[element.id] = {
                    left: element.style.left,
                    top: element.style.top
                };
            }
            
            localStorage.setItem('draggablePositions', JSON.stringify(positions));
        }
        
        // Restore element positions from localStorage
        function restoreElementPositions() {
            const positions = JSON.parse(localStorage.getItem('draggablePositions')) || {};
            
            // Restore patient field positions
            const patientFields = document.querySelectorAll('.patient-field');
            patientFields.forEach(field => {
                if (positions[field.id]) {
                    field.style.left = positions[field.id].left;
                    field.style.top = positions[field.id].top;
                }
            });
            
            // Restore signature position
            const signature = document.getElementById('signature-field');
            if (positions['signature']) {
                signature.style.right = positions['signature'].right;
                signature.style.bottom = positions['signature'].bottom;
            }
            
            // Restore doctor name position
            const doctorNameField = document.getElementById('doctor-name-field');
            if (positions['doctor-name-field']) {
                doctorNameField.style.right = positions['doctor-name-field'].right;
                doctorNameField.style.bottom = positions['doctor-name-field'].bottom;
            }
        }
        
        // Load XML data for all sections
        const complaintsData = loadXMLData('complaints.xml', 'complaint');
        const historyData = loadXMLData('history.xml', 'history');
        const investigationData = loadXMLData('investigation.xml', 'investigation');
        const diagnosisData = loadXMLData('diagnosis.xml', 'diagnosis');
        const adviceData = loadXMLData('advice.xml', 'advice');
        const followUpData = loadXMLData('follow_up.xml', 'follow_up');
        const instructionData = loadXMLData('instruction.xml', 'instruction');
        const findingsData = loadXMLData('findings.xml', 'finding');
        
        // Initialize draggable functionality for all elements
        window.onload = function() {
            // Restore saved positions first
            restoreElementPositions();
            
            // Make patient fields draggable
            const patientFields = document.querySelectorAll('.patient-field');
            patientFields.forEach(field => {
                makeDraggable(field);
            });
            
            // Make signature draggable
            const signature = document.getElementById('signature-field');
            makeDraggable(signature);
            
            // Initialize all sections as empty
            const sections = ['complaints-section', 'history-section', 'findings-section', 
                            'investigation-section', 'diagnosis-section', 'medication-section', 
                            'advise-section', 'followup-section'];
            
            sections.forEach(sectionId => {
                markSectionAsEmpty(sectionId);
            });
        };
        
        function addComplaint() {
            const list = document.getElementById('complaints-list');
            const li = document.createElement('li');
            const selectId = 'complaint-' + Date.now();
            li.innerHTML = `
                <select id="${selectId}"></select>
                <span class="select-value"></span>
                <button class="remove-btn" onclick="removeItem(this)">x</button>
            `;
            list.appendChild(li);
            
            // Initialize Select2 for the new complaint
            $('#' + selectId).select2({
                data: complaintsData,
                tags: true,
                placeholder: 'Select or enter complaint',
                allowClear: true
            });
            
            // Update display value when selection changes
            $('#' + selectId).on('change', function() {
                const selectedValue = $(this).select2('data')[0]?.text || '';
                $(this).siblings('.select-value').text(selectedValue);
            });
            
            markSectionAsNonEmpty('complaints-section');
        }
        
        function addHistory() {
            const list = document.getElementById('history-list');
            const li = document.createElement('li');
            const selectId = 'history-' + Date.now();
            li.innerHTML = `
                <select id="${selectId}"></select>
                <span class="select-value"></span>
                <button class="remove-btn" onclick="removeItem(this)">x</button>
            `;
            list.appendChild(li);
            
            // Initialize Select2 for the new history
            $('#' + selectId).select2({
                data: historyData,
                tags: true,
                placeholder: 'Select or enter history',
                allowClear: true
            });
            
            // Update display value when selection changes
            $('#' + selectId).on('change', function() {
                const selectedValue = $(this).select2('data')[0]?.text || '';
                $(this).siblings('.select-value').text(selectedValue);
            });
            
            markSectionAsNonEmpty('history-section');
        }
        
        function addFinding() {
            const list = document.getElementById('findings-list');
            const li = document.createElement('li');
            li.className = 'finding-item';
            const findingId = 'finding-' + Date.now();
            
            li.innerHTML = `
                <div class="finding-fields">
                    <select id="${findingId}-type" class="finding-type-select" style="width: 45%; margin-right: 5px;"></select>
                    <span class="finding-type-display"></span>
                    <input type="text" class="input-field finding-value-input" placeholder="Enter value" style="width: 45%;">
                    <span class="finding-value-display"></span>
                </div>
                <button class="remove-btn" onclick="removeFinding(this)">x</button>
            `;
            
            list.appendChild(li);
            
            // Initialize Select2 for the finding type
            $('#' + findingId + '-type').select2({
                data: findingsData,
                tags: true,
                placeholder: 'Select or enter finding type',
                allowClear: true
            });
            
            // Update display value when selection changes
            $('#' + findingId + '-type').on('change', function() {
                const selectedValue = $(this).select2('data')[0]?.text || '';
                $(this).siblings('.finding-type-display').text(selectedValue);
            });
            
            // Update display value when input changes
            $('#' + findingId + '-type').siblings('.finding-value-input').on('input', function() {
                const inputValue = $(this).val() || '';
                $(this).siblings('.finding-value-display').text(': ' + inputValue);
            });
            
            markSectionAsNonEmpty('findings-section');
        }
        
        function removeFinding(button) {
            const li = button.parentElement;
            const list = li.parentElement;
            li.remove();
            
            // Check if the list is now empty
            if (list.children.length === 0) {
                markSectionAsEmpty('findings-section');
            }
        }
        
        function addInvestigation() {
            const list = document.getElementById('investigation-list');
            const li = document.createElement('li');
            const selectId = 'investigation-' + Date.now();
            li.innerHTML = `
                <select id="${selectId}"></select>
                <span class="select-value"></span>
                <button class="remove-btn" onclick="removeItem(this)">x</button>
            `;
            list.appendChild(li);
            
            // Initialize Select2 for the new investigation
            $('#' + selectId).select2({
                data: investigationData,
                tags: true,
                placeholder: 'Select or enter investigation',
                allowClear: true
            });
            
            // Update display value when selection changes
            $('#' + selectId).on('change', function() {
                const selectedValue = $(this).select2('data')[0]?.text || '';
                $(this).siblings('.select-value').text(selectedValue);
            });
            
            markSectionAsNonEmpty('investigation-section');
        }
        
        function addDiagnosis() {
            const list = document.getElementById('diagnosis-list');
            const li = document.createElement('li');
            const selectId = 'diagnosis-' + Date.now();
            li.innerHTML = `
                <select id="${selectId}"></select>
                <span class="select-value"></span>
                <button class="remove-btn" onclick="removeItem(this)">x</button>
            `;
            list.appendChild(li);
            
            // Initialize Select2 for the new diagnosis
            $('#' + selectId).select2({
                data: diagnosisData,
                tags: true,
                placeholder: 'Select or enter diagnosis',
                allowClear: true
            });
            
            // Update display value when selection changes
            $('#' + selectId).on('change', function() {
                const selectedValue = $(this).select2('data')[0]?.text || '';
                $(this).siblings('.select-value').text(selectedValue);
            });
            
            markSectionAsNonEmpty('diagnosis-section');
        }
        
        function addMedication() {
            const list = document.getElementById('medication-list');
            const existingCount = list.children.length;
            medicationCount = existingCount + 1;
            
            const div = document.createElement('div');
            div.className = 'medication-item';
            div.setAttribute('data-drug-id', '');
            
            // Create unique IDs for this medication item
            const medicationId = 'medication-' + Date.now();
            const dosageId = 'dosage-' + Date.now();
            const durationId = 'duration-' + Date.now();
            const instructionId = 'instruction-' + Date.now();
            
            div.innerHTML = `
                <div class="medication-number">${medicationCount}.</div>
                <div class="medication-details">
                    <div class="medication-inputs">
                        <select class="medication-name-input select2-medicine" placeholder="Select Medication"></select>
                        <div class="medication-name-display" style="display: none;"></div>
                        <div class="medication-print-details" style="display: none;">
                            <span class="dosage-display"></span>
                            <span class="duration-display"></span>
                            <span class="instruction-display"></span>
                        </div>
                        <div class="medication-second-row">
                            <select id="${dosageId}" class="dosage-select">
                                <option value="">Select Dosage</option>
                                <option value="1+0+1">1+0+1</option>
                                <option value="0+0+1">0+0+1</option>
                                <option value="1+0+0">1+0+0</option>
                                <option value="1+1+1">1+1+1</option>
                                <option value="½+0+½">½+0+½</option>
                                <option value="1+1+0">1+1+0</option>
                                <option value="0+1+0">0+1+0</option>
                                <option value="0+1+1">0+1+1</option>
                                <option value="½+½+½">½+½+½</option>
                                <option value="2+0+2">2+0+2</option>
                            </select>
                            <input id="${durationId}" type="text" class="duration-input input-field" placeholder="Duration">
                            <select id="${instructionId}" class="instruction-select">
                                <option value=""></option>
                            </select>
                        </div>
                    </div>
                </div>
                <button class="remove-btn" onclick="removeMedication(this)">x</button>
            `;
            list.appendChild(div);
            
            // Add click event to medication item
            div.addEventListener('click', function(e) {
                // Don't trigger if clicking on remove button or select2 dropdown
                if (!e.target.classList.contains('remove-btn') && 
                    !e.target.closest('.select2') && 
                    !e.target.closest('.select2-selection')) {
                    const drugId = this.getAttribute('data-drug-id');
                    if (drugId) {
                        showDrugInfo(drugId);
                    }
                }
            });
            
            // Initialize Select2 for the new medication dropdown
            const selectElement = div.querySelector('.select2-medicine');
            initializeSelect2(selectElement, div);
            
            // Initialize Select2 for the instruction dropdown
            const instructionSelect = div.querySelector('.instruction-select');
            $(instructionSelect).select2({
                data: instructionData,
                tags: true,
                placeholder: 'Select or enter instruction',
                allowClear: true
            });
            
            // Update display value when instruction selection changes
            $(instructionSelect).on('change', function() {
                const selectedValue = $(this).select2('data')[0]?.text || '';
                $(this).closest('.medication-item').find('.instruction-display').text(selectedValue ? ' - ' + selectedValue : '');
            });
            
            // Update display value when dosage selection changes
            $(div).find('.dosage-select').on('change', function() {
                const selectedValue = $(this).val() || '';
                $(this).closest('.medication-item').find('.dosage-display').text(selectedValue ? ' - ' + selectedValue : '');
            });
            
            // Update display value when duration input changes
            $(div).find('.duration-input').on('input', function() {
                const inputValue = $(this).val() || '';
                $(this).closest('.medication-item').find('.duration-display').text(inputValue ? ' - ' + inputValue : '');
            });
            
            markSectionAsNonEmpty('medication-section');
        }
        
        function initializeSelect2(selectElement, medicationItem) {
            $(selectElement).select2({
                theme: 'bootstrap4',
                placeholder: 'Select Medication',
                allowClear: true,
                ajax: {
                    url: 'suggestions.php',
                    dataType: 'json',
                    delay: 300,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        if (data.error) {
                            return { results: [] };
                        }
                        
                        return {
                            results: data
                        };
                    },
                    cache: true
                },
                minimumInputLength: 1,
                tags: true, // Enable custom input for medication field
                createTag: function(params) {
                    return {
                        id: params.term,
                        text: params.term,
                        newOption: true
                    };
                },
                templateResult: formatMedicationSuggestion,
                templateSelection: formatMedicationSelection
            });
            
            // Handle selection event
            $(selectElement).on('select2:select', function(e) {
                const data = e.params.data;
                const medicationDisplay = $(this).siblings('.medication-name-display');
                
                // Store the drug ID in the medication item
                medicationItem.setAttribute('data-drug-id', data.id);
                
                // Format the medication name with strength and dosage form
                let displayText = data.text;
                if (data.strength) {
                    displayText += ' ' + data.strength;
                }
                if (data.dosage_form_name) {
                    displayText += ' (' + data.dosage_form_name + ')';
                }
                
                // Update the display text for printing
                medicationDisplay.text(displayText);
            });
            
            // Handle clear event
            $(selectElement).on('select2:clear', function() {
                // Remove the drug ID from the medication item
                medicationItem.setAttribute('data-drug-id', '');
                // Clear the display text
                $(this).siblings('.medication-name-display').text('');
            });
        }
        
        function formatMedicationSuggestion(suggestion) {
            if (!suggestion.id) {
                return suggestion.text;
            }
            
            const $container = $(
                '<div class="suggestion-item">' + suggestion.text + '</div>' +
                '<div class="suggestion-details">' + 
                (suggestion.generic_name ? 'Generic: ' + suggestion.generic_name : '') +
                (suggestion.strength ? ' - ' + suggestion.strength : '') +
                (suggestion.dosage_form_name ? ' - ' + suggestion.dosage_form_name : '') +
                (suggestion.indication_name ? '<br>Indication: ' + suggestion.indication_name : '') +
                '</div>' +
                '<div class="suggestion-meta">' +
                '<span>' + (suggestion.manufacturer_name || 'Unknown Manufacturer') + '</span>' +
                '<span>' + (suggestion.package_container || 'Unknown Package') + '</span>' +
                '</div>'
            );
            
            return $container;
        }
        
        function formatMedicationSelection(suggestion) {
            // Format the selection to show brand name with strength and dosage form
            let displayText = suggestion.text || suggestion.brand_name || '';
            if (suggestion.strength) {
                displayText += ' ' + suggestion.strength;
            }
            if (suggestion.dosage_form_name) {
                displayText += ' (' + suggestion.dosage_form_name + ')';
            }
            
            return displayText;
        }
        
        function showDrugInfo(drugId) {
            // Show loading state
            const drugInfoPanel = document.getElementById('drug-info-panel');
            const drugInfoContent = document.getElementById('drug-info-content');
            const drugInfoTitle = document.getElementById('drug-info-title');
            
            drugInfoPanel.style.display = 'flex';
            drugInfoContent.innerHTML = '<div class="loading"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div> <span>Loading drug information...</span></div>';
            
            // Fetch drug details
            $.ajax({
                url: 'drug_details.php',
                dataType: 'json',
                data: {
                    id: drugId
                },
                success: function(data) {
                    // Check for errors
                    if (data.error) {
                        drugInfoContent.innerHTML = '<div class="error-message">Error: ' + data.error + '</div>';
                        return;
                    }
                    
                    // Update title
                    drugInfoTitle.textContent = data.brand_name + ' (' + data.generic_name + ')';
                    
                    // Display drug information
                    let html = '';
                    
                    // Add basic drug information
                    html += `
                        <div class="drug-basic-info">
                            <div class="drug-basic-info-row">
                                <div class="drug-basic-info-label">Brand Name:</div>
                                <div class="drug-basic-info-value">${data.brand_name || 'N/A'}</div>
                            </div>
                            <div class="drug-basic-info-row">
                                <div class="drug-basic-info-label">Generic Name:</div>
                                <div class="drug-basic-info-value">${data.generic_name || 'N/A'}</div>
                            </div>
                            <div class="drug-basic-info-row">
                                <div class="drug-basic-info-label">Strength:</div>
                                <div class="drug-basic-info-value">${data.strength || 'N/A'}</div>
                            </div>
                            <div class="drug-basic-info-row">
                                <div class="drug-basic-info-label">Dosage Form:</div>
                                <div class="drug-basic-info-value">${data.dosage_form_name || 'N/A'}</div>
                            </div>
                            <div class="drug-basic-info-row">
                                <div class="drug-basic-info-label">Manufacturer:</div>
                                <div class="drug-basic-info-value">${data.manufacturer_name || 'N/A'}</div>
                            </div>
                            <div class="drug-basic-info-row">
                                <div class="drug-basic-info-label">Package:</div>
                                <div class="drug-basic-info-value">${data.package_container || 'N/A'}</div>
                            </div>
                            <div class="drug-basic-info-row">
                                <div class="drug-basic-info-label">Indication:</div>
                                <div class="drug-basic-info-value">${data.indication_name || 'N/A'}</div>
                            </div>
                        </div>
                    `;
                    
                    // Add all description fields
                    const descriptions = [
                        { title: 'Indication Description', content: data.indication_description },
                        { title: 'Therapeutic Class Description', content: data.therapeutic_class_description },
                        { title: 'Pharmacology Description', content: data.pharmacology_description },
                        { title: 'Dosage Description', content: data.dosage_description },
                        { title: 'Administration Description', content: data.administration_description },
                        { title: 'Interaction Description', content: data.interaction_description },
                        { title: 'Contraindications Description', content: data.contraindications_description },
                        { title: 'Side Effects Description', content: data.side_effects_description },
                        { title: 'Pregnancy and Lactation Description', content: data.pregnancy_and_lactation_description },
                        { title: 'Precautions Description', content: data.precautions_description },
                        { title: 'Pediatric Usage Description', content: data.pediatric_usage_description },
                        { title: 'Overdose Effects Description', content: data.overdose_effects_description },
                        { title: 'Duration of Treatment Description', content: data.duration_of_treatment_description },
                        { title: 'Reconstitution Description', content: data.reconstitution_description },
                        { title: 'Storage Conditions Description', content: data.storage_conditions_description }
                    ];
                    
                    descriptions.forEach(desc => {
                        if (desc.content) {
                            html += `
                                <div class="drug-info-section">
                                    <div class="drug-info-title">${desc.title}</div>
                                    <div class="drug-info-text">${desc.content}</div>
                                </div>
                            `;
                        }
                    });
                    
                    drugInfoContent.innerHTML = html;
                },
                error: function() {
                    drugInfoContent.innerHTML = '<div class="error-message">Network error. Please try again.</div>';
                }
            });
        }
        
        function closeDrugInfo() {
            document.getElementById('drug-info-panel').style.display = 'none';
        }
        
        function addAdvise() {
            const list = document.getElementById('advise-list');
            const li = document.createElement('li');
            const selectId = 'advise-' + Date.now();
            li.innerHTML = `
                <select id="${selectId}"></select>
                <span class="select-value"></span>
                <button class="remove-btn" onclick="removeItem(this)">x</button>
            `;
            list.appendChild(li);
            
            // Initialize Select2 for the new advise
            $('#' + selectId).select2({
                data: adviceData,
                tags: true,
                placeholder: 'Select or enter advise',
                allowClear: true
            });
            
            // Update display value when selection changes
            $('#' + selectId).on('change', function() {
                const selectedValue = $(this).select2('data')[0]?.text || '';
                $(this).siblings('.select-value').text(selectedValue);
            });
            
            markSectionAsNonEmpty('advise-section');
        }
        
        function addFollowUp() {
            const list = document.getElementById('followup-list');
            const li = document.createElement('li');
            const selectId = 'followup-' + Date.now();
            li.innerHTML = `
                <select id="${selectId}"></select>
                <span class="select-value"></span>
                <button class="remove-btn" onclick="removeItem(this)">x</button>
            `;
            list.appendChild(li);
            
            // Initialize Select2 for the new follow up
            $('#' + selectId).select2({
                data: followUpData,
                tags: true,
                placeholder: 'Select or enter follow up',
                allowClear: true
            });
            
            // Update display value when selection changes
            $('#' + selectId).on('change', function() {
                const selectedValue = $(this).select2('data')[0]?.text || '';
                $(this).siblings('.select-value').text(selectedValue);
            });
            
            markSectionAsNonEmpty('followup-section');
        }
        
        function removeItem(button) {
            const li = button.parentElement;
            const list = li.parentElement;
            li.remove();
            
            // Check if the list is now empty
            if (list.children.length === 0) {
                const sectionId = list.parentElement.id;
                markSectionAsEmpty(sectionId);
            }
        }
        
        function removeMedication(button) {
            const div = button.parentElement;
            const list = div.parentElement;
            div.remove();
            
            // Update medication numbering
            updateMedicationNumbers();
            
            // Check if the list is now empty
            if (list.children.length === 0) {
                markSectionAsEmpty('medication-section');
            }
        }
        
        function updateMedicationNumbers() {
            const medications = document.querySelectorAll('#medication-list .medication-item');
            medications.forEach((med, index) => {
                const numberElement = med.querySelector('.medication-number');
                numberElement.textContent = (index + 1) + '.';
            });
        }
        
        function markSectionAsNonEmpty(sectionId) {
            const section = document.getElementById(sectionId);
            section.classList.remove('empty-section');
        }
        
        function markSectionAsEmpty(sectionId) {
            const section = document.getElementById(sectionId);
            section.classList.add('empty-section');
        }
        
        // Function to store selected values for printing
        function storeSelectedValues() {
            // Update patient information
            const patientName = document.getElementById('patient-name').value;
            document.getElementById('patient-name-display').textContent = patientName;

            const patientAge = document.getElementById('patient-age').value;
            document.getElementById('patient-age-display').textContent = patientAge;

            const prescriptionDate = document.getElementById('prescription-date').value;
            if (prescriptionDate) {
                const date = new Date(prescriptionDate);
                const formattedDate = date.toLocaleDateString('en-GB', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric'
                });
                document.getElementById('prescription-date-display').textContent = formattedDate;
            }

            // Update doctor name
            const doctorName = $('#doctor-name').select2('data')[0]?.text || '';
            $('#doctor-name-display').text(doctorName);

            // Update complaints
            $('#complaints-list li').each(function() {
                const select = $(this).find('select');
                const selectedValue = select.select2('data')[0]?.text || '';
                $(this).find('.select-value').text(selectedValue);
            });

            // Update history
            $('#history-list li').each(function() {
                const select = $(this).find('select');
                const selectedValue = select.select2('data')[0]?.text || '';
                $(this).find('.select-value').text(selectedValue);
            });

            // Update findings
            $('#findings-list .finding-item').each(function() {
                const findingType = $(this).find('.finding-type-select').select2('data')[0]?.text || '';
                const findingValue = $(this).find('.finding-value-input').val() || '';
                
                $(this).find('.finding-type-display').text(findingType);
                $(this).find('.finding-value-display').text(': ' + findingValue);
            });

            // Update investigation
            $('#investigation-list li').each(function() {
                const select = $(this).find('select');
                const selectedValue = select.select2('data')[0]?.text || '';
                $(this).find('.select-value').text(selectedValue);
            });

            // Update diagnosis
            $('#diagnosis-list li').each(function() {
                const select = $(this).find('select');
                const selectedValue = select.select2('data')[0]?.text || '';
                $(this).find('.select-value').text(selectedValue);
            });

            // Update advise
            $('#advise-list li').each(function() {
                const select = $(this).find('select');
                const selectedValue = select.select2('data')[0]?.text || '';
                $(this).find('.select-value').text(selectedValue);
            });

            // Update follow up
            $('#followup-list li').each(function() {
                const select = $(this).find('select');
                const selectedValue = select.select2('data')[0]?.text || '';
                $(this).find('.select-value').text(selectedValue);
            });

            // Update medications
            $('#medication-list .medication-item').each(function() {
                const medicationSelect = $(this).find('.select2-medicine');
                const medicationData = medicationSelect.select2('data')[0];
                let medicationName = '';
                
                if (medicationData) {
                    medicationName = medicationData.text || '';
                    if (medicationData.strength) {
                        medicationName += ' ' + medicationData.strength;
                    }
                    if (medicationData.dosage_form_name) {
                        medicationName += ' (' + medicationData.dosage_form_name + ')';
                    }
                }
                
                const dosage = $(this).find('.dosage-select').val() || '';
                const duration = $(this).find('.duration-input').val() || '';
                const instruction = $(this).find('.instruction-select').select2('data')[0]?.text || '';
                
                $(this).find('.medication-name-display').text(medicationName);
                
                // Update the print details container
                const printDetails = $(this).find('.medication-print-details');
                printDetails.find('.dosage-display').text(dosage ? ' - ' + dosage : '');
                printDetails.find('.duration-display').text(duration ? ' - ' + duration : '');
                
                // Only show instruction if it's not empty
                if (instruction) {
                    printDetails.find('.instruction-display').text(' - ' + instruction);
                } else {
                    printDetails.find('.instruction-display').text('');
                }
            });
        }
        
        function printPrescription() {
            // Store selected values before printing
            storeSelectedValues();
            
            // Print the page
            window.print();
        }
        
        // Function to clear the form
        function clearForm() {
            // Clear patient information
            document.getElementById('patient-name').value = '';
            document.getElementById('patient-name-display').textContent = '';
            
            document.getElementById('patient-age').value = '';
            document.getElementById('patient-age-display').textContent = '';
            
            // Reset date to today
            document.getElementById('prescription-date').valueAsDate = new Date();
            const date = new Date(document.getElementById('prescription-date').value);
            const formattedDate = date.toLocaleDateString('en-GB', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });
            document.getElementById('prescription-date-display').textContent = formattedDate;
            
            // Clear all lists
            document.getElementById('complaints-list').innerHTML = '';
            document.getElementById('history-list').innerHTML = '';
            document.getElementById('findings-list').innerHTML = '';
            document.getElementById('investigation-list').innerHTML = '';
            document.getElementById('diagnosis-list').innerHTML = '';
            document.getElementById('medication-list').innerHTML = '';
            document.getElementById('advise-list').innerHTML = '';
            document.getElementById('followup-list').innerHTML = '';
            
            // Reset medication count
            medicationCount = 0;
            
            // Mark all sections as empty
            const sections = ['complaints-section', 'history-section', 'findings-section', 
                            'investigation-section', 'diagnosis-section', 'medication-section', 
                            'advise-section', 'followup-section'];
            
            sections.forEach(sectionId => {
                markSectionAsEmpty(sectionId);
            });
            
            // Close drug info panel if open
            document.getElementById('drug-info-panel').style.display = 'none';
            
            // Note: Doctor name is not cleared as requested
        }
        
        // Function to process the cloned DOM for PDF generation
        function processCloneForPDF(clone) {
            // Remove elements that shouldn't be in the PDF
            const elementsToRemove = clone.querySelectorAll('.add-btn, .remove-btn, .print-btn, .clear-btn, .email-btn, .settings-btn, .patient-field-handle, .signature-handle, .select2-container, .medication-second-row');
            elementsToRemove.forEach(element => element.remove());
            
            // Show hidden elements for PDF
            const hiddenElements = clone.querySelectorAll('.patient-display, .doctor-display, .select-value, .finding-type-display, .finding-value-display, .medication-name-display, .medication-print-details');
            hiddenElements.forEach(element => {
                element.style.display = 'inline';
                element.style.fontWeight = 'bold';
            });
            
            // Hide input elements and show display elements for patient info
            const patientInputs = clone.querySelectorAll('.patient-input');
            patientInputs.forEach(input => {
                input.style.display = 'none';
            });
            
            const patientDisplays = clone.querySelectorAll('.patient-display');
            patientDisplays.forEach(display => {
                display.style.display = 'inline';
                display.style.fontWeight = 'bold';
            });
            
            // Hide doctor input and show doctor display
            const doctorInput = clone.querySelector('#doctor-name');
            const doctorDisplay = clone.querySelector('#doctor-name-display');
            if (doctorInput) {
                doctorInput.style.display = 'none';
            }
            if (doctorDisplay) {
                doctorDisplay.style.display = 'inline';
                doctorDisplay.style.fontWeight = 'bold';
            }
            
            // Hide empty instruction displays
            const emptyInstructionDisplays = clone.querySelectorAll('.instruction-display:empty');
            emptyInstructionDisplays.forEach(display => {
                display.style.display = 'none';
            });
            
            // Ensure all medication details are visible
            const medicationDetails = clone.querySelectorAll('.medication-print-details');
            medicationDetails.forEach(detail => {
                detail.style.display = 'inline';
            });
            
            // Ensure all finding details are visible
            const findingDetails = clone.querySelectorAll('.finding-type-display, .finding-value-display');
            findingDetails.forEach(detail => {
                detail.style.display = 'inline';
            });
        }
    </script>
</body>
</html>