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
    
    // Get search term
    $searchTerm = isset($_GET['q']) ? trim($_GET['q']) : '';
    
    // Only process if search term is provided
    if (empty($searchTerm)) {
        echo json_encode([]);
        exit;
    }
    
    // Prepare SQL query for suggestions - optimized for performance
    $sql = "
        SELECT 
            m.brand_id AS id,
            m.brand_name AS text,
            m.generic AS generic_name,
            m.strength,
            m.package_container,
            i.indication_name,
            mf.manufacturer_name,
            df.dosage_form_name
        FROM medicine m
        LEFT JOIN generic g ON m.generic = g.generic_name
        LEFT JOIN indication i ON g.indication = i.indication_name
        LEFT JOIN manufacturer mf ON m.manufacturer = mf.manufacturer_name
        LEFT JOIN dosage_form df ON m.dosage_form = df.dosage_form_name
        WHERE m.brand_name LIKE :search 
           OR m.generic LIKE :search 
           OR i.indication_name LIKE :search
           OR mf.manufacturer_name LIKE :search
           OR df.dosage_form_name LIKE :search
        ORDER BY 
            CASE 
                WHEN m.brand_name LIKE :searchExact THEN 1
                WHEN m.generic LIKE :searchExact THEN 2
                WHEN i.indication_name LIKE :searchExact THEN 3
                WHEN mf.manufacturer_name LIKE :searchExact THEN 4
                WHEN df.dosage_form_name LIKE :searchExact THEN 5
                ELSE 6
            END,
            m.brand_name
        LIMIT 50
    ";
    
    $stmt = $db->prepare($sql);
    $searchParam = '%' . $searchTerm . '%';
    $searchExact = $searchTerm . '%';
    $stmt->bindParam(':search', $searchParam, PDO::PARAM_STR);
    $stmt->bindParam(':searchExact', $searchExact, PDO::PARAM_STR);
    $stmt->execute();
    
    // Fetch results
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Return JSON
    header('Content-Type: application/json');
    echo json_encode($results);
    
} catch (Exception $e) {
    // Return error
    header('Content-Type: application/json');
    echo json_encode(['error' => $e->getMessage()]);
}
?>