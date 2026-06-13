<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Routing System</title>
    <style>
        body { font-family: system-ui, sans-serif; padding: 2rem; max-width: 900px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .upload-section { border: 2px dashed #ccc; padding: 20px; text-align: center; margin-bottom: 2rem; }
    </style>
</head>
<body>

    <h1>Ordance Factory Inventory Routing</h1>

    <div class="upload-section">
        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <label><strong>Select Inventory CSV File:</strong></label><br><br>
            <input type="file" name="inventory_csv" accept=".csv" required>
            <button type="submit" name="submit">Upload and Update Table</button>
        </form>
    </div>

    <h2>Current Routing Data</h2>
    <table>
        <tr>
            <!--<th>ID</th>-->
            <th>Inventory Date</th>
            <th>Destination Section</th>
            <th>Box Quantity</th>
            <th>System Log Time</th>
        </tr>
        <?php

        
        $sql = "SELECT * FROM inventory_moves ORDER BY id DESC";
        $result = $conn->query($sql);

        // Added a quick safety check ($result) to prevent future crashes
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                //echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . $row["inventory_date"] . "</td>";
                echo "<td>" . htmlspecialchars($row["destination_section"]) . "</td>";
                echo "<td><strong>" . $row["box_quantity"] . " boxes</strong></td>";
                echo "<td>" . $row["upload_timestamp"] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No inventory records found yet. Upload a CSV to begin!</td></tr>";
        }
        ?>
    </table>

</body>
</html>