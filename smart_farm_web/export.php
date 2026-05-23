<?php
// export.php
$conn = new mysqli("localhost", "root", "", "smart_farm_db");
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=smart_farm_data.csv');

$output = fopen('php://output', 'w');
fputcsv($output, array('Log ID', 'Device ID', 'Temp (C)', 'Humidity (%)', 'Soil (%)', 'Recorded Time'));

$result = $conn->query("SELECT * FROM sensor_logs ORDER BY recorded_at DESC");
while($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}
fclose($output);
?>