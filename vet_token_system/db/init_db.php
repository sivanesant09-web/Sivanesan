<?php
include 'config.php';

// Read the SQL file
$sql = file_get_contents('database_setup.sql');

// Execute multi-query
if ($conn->multi_query($sql)) {
    echo "Database and tables created successfully (or already exist).";
    do {
        // Store first result set
        if ($result = $conn->store_result()) {
            $result->free();
        }
        // Check if there are more result-sets
    } while ($conn->next_result());
} else {
    echo "Error creating database/tables: " . $conn->error;
}

$conn->close();
?>
