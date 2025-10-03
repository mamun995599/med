<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drug Information Search</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme/dist/select2-bootstrap4.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 20px;
        }
        .search-container {
            max-width: 900px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .search-box {
            margin-bottom: 20px;
        }
        .select2-container {
            width: 100% !important;
        }
        .result-card {
            margin-top: 20px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
            display: none;
        }
        .result-header {
            background-color: #0d6efd;
            color: white;
            padding: 15px;
        }
        .result-body {
            padding: 20px;
        }
        .description-section {
            margin-bottom: 20px;
        }
        .description-title {
            font-weight: bold;
            color: #495057;
            margin-bottom: 5px;
        }
        .description-content {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            border-left: 4px solid #0d6efd;
        }
        .no-results {
            text-align: center;
            padding: 30px;
            color: #6c757d;
        }
        .loading {
            text-align: center;
            padding: 20px;
        }
        .spinner-border {
            width: 1.5rem;
            height: 1.5rem;
        }
        .search-info {
            margin-top: 10px;
            font-size: 0.9rem;
            color: #6c757d;
        }
        .suggestion-item {
            font-weight: bold;
        }
        .suggestion-details {
            font-size: 0.8em;
            color: #6c757d;
        }
        .suggestion-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.75em;
            color: #6c757d;
            margin-top: 3px;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
        .select2-results__option--highlighted .suggestion-item {
            color: white;
        }
        .select2-results__option--highlighted .suggestion-details,
        .select2-results__option--highlighted .suggestion-meta {
            color: rgba(255, 255, 255, 0.8);
        }
        
        /* Center text in Select2 search box */
        .select2-container--bootstrap4 .select2-selection--single {
            height: 50px;
            padding-top: 0;
        }
        .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
            line-height: 48px; /* Adjust to match the height of the input */
            padding-left: 12px;
            color: #495057;
        }
        .select2-container--bootstrap4 .select2-selection--single .select2-selection__placeholder {
            line-height: 48px; /* Center placeholder vertically */
            color: #6c757d;
        }
        .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
            height: 48px; /* Match the height of the input */
        }
        .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow b {
            top: 60%; /* Adjust arrow position */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="search-container">
            <h1 class="text-center mb-4">Drug Information Search</h1>
            <p class="text-center text-muted mb-4">Search by brand name, generic name, indication, manufacturer, or dosage form</p>
            
            <div class="search-box">
                <select id="drugSearch" class="form-control" placeholder="Enter drug name or indication..."></select>
                <div class="search-info">
                    Start typing to see suggestions. Select a drug to view detailed information.
                </div>
            </div>
            
            <div id="searchResults">
                <div class="no-results">
                    <p>Select a drug to view detailed information</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2 with AJAX
            $('#drugSearch').select2({
                theme: 'bootstrap4',
                placeholder: 'Enter drug name or indication...',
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
                        // Check for errors
                        if (data.error) {
                            return { results: [] };
                        }
                        
                        return {
                            results: data
                        };
                    },
                    cache: true
                },
                minimumInputLength: 1, // Changed to 1 to start searching after one letter
                templateResult: formatSuggestion,
                templateSelection: formatSelection
            });
            
            $('#drugSearch').on('select2:select', function(e) {
                const drugId = e.params.data.id;
                loadDrugDetails(drugId);
            });
            
            $('#drugSearch').on('select2:clear', function() {
                $('#searchResults').html('<div class="no-results"><p>Select a drug to view detailed information</p></div>');
            });
            
            function formatSuggestion(suggestion) {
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
            
            function formatSelection(suggestion) {
                // Return the text property which should be the brand name
                return suggestion.text || suggestion.brand_name || '';
            }
            
            function loadDrugDetails(drugId) {
                // Show loading indicator
                $('#searchResults').html('<div class="loading"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div> <span>Loading drug information...</span></div>');
                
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
                            $('#searchResults').html('<div class="error-message">Error: ' + data.error + '</div>');
                            return;
                        }
                        
                        displayDrugDetails(data);
                    },
                    error: function() {
                        $('#searchResults').html('<div class="error-message">Network error. Please try again.</div>');
                    }
                });
            }
            
            function displayDrugDetails(drug) {
                let html = `
                    <div class="result-card" style="display: block;">
                        <div class="result-header">
                            <h4>${drug.brand_name} (${drug.generic_name})</h4>
                            <p class="mb-0">Indication: ${drug.indication_name}</p>
                        </div>
                        <div class="result-body">
                `;
                
                // Add all description fields
                const descriptions = [
                    { title: 'Indication Description', content: drug.indication_description },
                    { title: 'Therapeutic Class Description', content: drug.therapeutic_class_description },
                    { title: 'Pharmacology Description', content: drug.pharmacology_description },
                    { title: 'Dosage Description', content: drug.dosage_description },
                    { title: 'Administration Description', content: drug.administration_description },
                    { title: 'Interaction Description', content: drug.interaction_description },
                    { title: 'Contraindications Description', content: drug.contraindications_description },
                    { title: 'Side Effects Description', content: drug.side_effects_description },
                    { title: 'Pregnancy and Lactation Description', content: drug.pregnancy_and_lactation_description },
                    { title: 'Precautions Description', content: drug.precautions_description },
                    { title: 'Pediatric Usage Description', content: drug.pediatric_usage_description },
                    { title: 'Overdose Effects Description', content: drug.overdose_effects_description },
                    { title: 'Duration of Treatment Description', content: drug.duration_of_treatment_description },
                    { title: 'Reconstitution Description', content: drug.reconstitution_description },
                    { title: 'Storage Conditions Description', content: drug.storage_conditions_description }
                ];
                
                descriptions.forEach(desc => {
                    if (desc.content) {
                        html += `
                            <div class="description-section">
                                <div class="description-title">${desc.title}</div>
                                <div class="description-content">${desc.content}</div>
                            </div>
                        `;
                    }
                });
                
                html += `
                        </div>
                    </div>
                `;
                
                $('#searchResults').html(html);
            }
        });
    </script>
</body>
</html>