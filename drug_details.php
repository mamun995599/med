<?php
// Database configuration
 $db_file = 'drug_database.db';

try {
    // Check if database file exists
    if (!file_exists($db_file)) {
        throw new Exception("Database file not found");
    }
    
    // Create SQLite connection
    $db = new PDO('sqlite:' . $db_file);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Enable foreign keys
    $db->exec("PRAGMA foreign_keys = ON");
    
    // Get drug ID
    $drugId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($drugId <= 0) {
        echo json_encode(['error' => 'Invalid drug ID']);
        exit;
    }
    
    // Prepare SQL query for drug details - get all necessary fields
    $sql = "
        SELECT 
            m.brand_name,
            m.generic AS generic_name,
            m.strength,
            m.dosage_form AS dosage_form_name,
            m.manufacturer AS manufacturer_name,
            m.package_container,
            i.indication_name,
            g.indication_description,
            g.therapeutic_class_description,
            g.pharmacology_description,
            g.dosage_description,
            g.administration_description,
            g.interaction_description,
            g.contraindications_description,
            g.side_effects_description,
            g.pregnancy_and_lactation_description,
            g.precautions_description,
            g.pediatric_usage_description,
            g.overdose_effects_description,
            g.duration_of_treatment_description,
            g.reconstitution_description,
            g.storage_conditions_description
        FROM medicine m
        LEFT JOIN generic g ON m.generic = g.generic_name
        LEFT JOIN indication i ON g.indication = i.indication_name
        WHERE m.brand_id = :drugId
    ";
    
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':drugId', $drugId, PDO::PARAM_INT);
    $stmt->execute();
    
    // Fetch result
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$result) {
        echo json_encode(['error' => 'Drug not found']);
        exit;
    }
    
    // Return JSON
    header('Content-Type: application/json');
    echo json_encode($result);
    
} catch (Exception $e) {
    // Return error
    header('Content-Type: application/json');
    echo json_encode(['error' => $e->getMessage()]);
}
?>