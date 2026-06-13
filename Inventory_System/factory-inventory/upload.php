<?php

include 'db.php';

if (isset($_POST['submit'])) {
    if (!empty($_FILES['inventory_csv']['name'])) {
        $file_tmp = $_FILES['inventory_csv']['tmp_name'];
        $file_name = $_FILES['inventory_csv']['name'];
        
        // Security Check: Enforce CSV
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        if ($file_ext !== 'csv') {
            die("<h2>🚨 File Format Error</h2><p>Please upload a .csv file, not an Excel file.</p><a href='index.php'>Go Back</a>");
        }
        
        if (($handle = fopen($file_tmp, "r")) !== FALSE) {
            $is_header = true;
            
            while (($data = fgetcsv($handle, 1000, ",", "\"", "\\")) !== FALSE) {
                // Skip the first row (headers)
                if ($is_header) {
                    $is_header = false;
                    continue; 
                }
                
                // Skip empty rows
                if (count($data) < 2) continue; 
                
                // Grab the Date (Column 1)
                $raw_date = $conn->real_escape_string($data[1] ?? '');
                if (empty($raw_date)) continue; // Skip if there is no date
                
                $formatted_date = date("Y-m-d", strtotime(str_replace('/', '-', $raw_date)));
                
                // REVERTED TO YOUR CORRECT SETUP
                $sections = [
                    'MM' => 2,
                    'HCC' => 3,
                    'Extrusion Foundry' => 4,
                    'Electrical' => 5
                ];
                
                // Loop through each section column for this specific date
                foreach ($sections as $section_name => $col_index) {
                    $quantity = (int)($data[$col_index] ?? 0);
                    
                    if ($quantity > 0) {
                        // 1. CHECK IF RECORD ALREADY EXISTS
                        $check_sql = "SELECT id FROM inventory_moves WHERE inventory_date = '$formatted_date' AND destination_section = '$section_name'";
                        $check_result = $conn->query($check_sql);
                        
                        if ($check_result && $check_result->num_rows > 0) {
                            // 2a. IT EXISTS: Update the existing quantity
                            $update_sql = "UPDATE inventory_moves 
                                           SET box_quantity = '$quantity', upload_timestamp = CURRENT_TIMESTAMP 
                                           WHERE inventory_date = '$formatted_date' AND destination_section = '$section_name'";
                            $conn->query($update_sql);
                        } else {
                            // 2b. DOES NOT EXIST: Insert a brand new row
                            $insert_sql = "INSERT INTO inventory_moves (inventory_date, destination_section, box_quantity) 
                                           VALUES ('$formatted_date', '$section_name', '$quantity')";
                            $conn->query($insert_sql);
                        }
                    }
                }
            }
            fclose($handle);
        }
        header("Location: index.php");
        exit();
    }
}
?>