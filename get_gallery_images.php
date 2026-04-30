<?php
include 'dbconnection.php';

// Set headers for JSON response
header('Content-Type: application/json');

// Get report ID from URL
$report_id = isset($_GET['report_id']) ? intval($_GET['report_id']) : 0;

// Fetch report details
$report_sql = "SELECT gallery_images FROM ecosystem_reports WHERE id = ? AND status = 'approved'";
$stmt = $conn->prepare($report_sql);
$stmt->bind_param("i", $report_id);
$stmt->execute();
$report = $stmt->get_result()->fetch_assoc();

// Parse gallery images JSON
$gallery_images = [];
if (!empty($report['gallery_images'])) {
    $gallery_images = json_decode($report['gallery_images'], true);
}

echo json_encode($gallery_images);
?> 