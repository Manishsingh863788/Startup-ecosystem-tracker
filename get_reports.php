<?php
include 'dbconnection.php';

// Set headers for JSON response
header('Content-Type: application/json');

// Get parameters
$ecosystem = isset($_GET['ecosystem']) ? $_GET['ecosystem'] : '';
$lat = isset($_GET['lat']) ? $_GET['lat'] : '';
$lng = isset($_GET['lng']) ? $_GET['lng'] : '';

// Build query (only approved reports)
$sql = "SELECT * FROM ecosystem_reports WHERE status = 'approved'";
$params = [];
$types = '';

// Filter by Ecosystem Type
if ($ecosystem) {
    $sql .= " AND ecosystem_type = ?";
    $params[] = $ecosystem;
    $types .= "s";
}

// Filter by Location (within a small range, e.g., ±0.5 degrees)
if ($lat && $lng) {
    $lat = floatval($lat);
    $lng = floatval($lng);
    $lat_min = $lat - 0.5;
    $lat_max = $lat + 0.5;
    $lng_min = $lng - 0.5;
    $lng_max = $lng + 0.5;
    $sql .= " AND location_lat BETWEEN ? AND ? AND location_lng BETWEEN ? AND ?";
    $params[] = $lat_min;
    $params[] = $lat_max;
    $params[] = $lng_min;
    $params[] = $lng_max;
    $types .= "dddd";
}

$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$reports = [];
while ($row = $result->fetch_assoc()) {
    // Parse gallery images JSON
    if (!empty($row['gallery_images'])) {
        $row['gallery_images'] = json_decode($row['gallery_images'], true);
    } else {
        $row['gallery_images'] = [];
    }
    $reports[] = $row;
}

echo json_encode($reports);
?>