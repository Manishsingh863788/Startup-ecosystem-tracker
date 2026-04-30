<?php
include 'dbconnection.php';

// Add gallery_images column to ecosystem_reports table
$sql = "ALTER TABLE ecosystem_reports ADD COLUMN gallery_images TEXT DEFAULT NULL";
if ($conn->query($sql) === TRUE) {
    echo "Column added successfully";
} else {
    echo "Error adding column: " . $conn->error;
}
?> 