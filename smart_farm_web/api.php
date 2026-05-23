<?php
// api.php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "smart_farm_db");
if ($conn->connect_error) die(json_encode(["error" => "DB Connection Failed"]));

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 1; 

// 1. จำลองข้อมูล (Simulate) - บันทึกลง sensor_logs และอัปเดต device_state
if ($action == 'simulate_data') {
    $t = 28 + (rand(-20, 30) / 10);
    $h = 60 + (rand(-100, 100) / 10);
    $s = rand(30, 80);
    
    // Insert Log
    $conn->query("INSERT INTO sensor_logs (device_id, temperature, humidity, soil_moisture) VALUES ($id, $t, $h, $s)");
    // Update Current State
    $conn->query("UPDATE device_state SET temperature=$t, humidity=$h, soil_moisture=$s WHERE device_id=$id");
    
    echo json_encode(["success" => true, "msg" => "Data simulated for Device $id"]);
    exit;
}

// 2. ดึงค่าล่าสุด (Realtime) - แก้ชื่อ column ให้ตรง DB (device_name)
if ($action == 'get_latest') {
    $sql = "SELECT d.device_name, d.status as conn_status, s.* FROM devices d 
            JOIN device_state s ON d.id = s.device_id 
            WHERE d.id = $id";
    $result = $conn->query($sql);
    
    // ถ้ายังไม่มี State ให้ส่งค่า Default กลับไป
    if($result->num_rows == 0) {
        echo json_encode(["device_name" => "Unknown", "conn_status" => "offline", "temperature"=>0, "humidity"=>0, "soil_moisture"=>0, "pump_status"=>0, "mode"=>"manual"]);
    } else {
        echo json_encode($result->fetch_assoc());
    }
    exit;
}

// 3. สั่งงานปั๊ม
if ($action == 'toggle_pump') {
    $status = $_GET['status'];
    $conn->query("UPDATE device_state SET pump_status = $status, mode = 'manual' WHERE device_id = $id");
    echo json_encode(["success" => true]);
    exit;
}

// 4. เปลี่ยนโหมด Auto/Manual
if ($action == 'toggle_mode') {
    $mode = $_GET['mode'];
    $conn->query("UPDATE device_state SET mode = '$mode' WHERE device_id = $id");
    echo json_encode(["success" => true]);
    exit;
}

// 5. ดึงประวัติกราฟ
if ($action == 'get_history') {
    $limit = 20; // เอาแค่ 20 จุดล่าสุดพอ เดี๋ยวโหลดช้า
    $result = $conn->query("SELECT * FROM sensor_logs WHERE device_id = $id ORDER BY recorded_at DESC LIMIT $limit");
    $data = [];
    while($row = $result->fetch_assoc()) { $data[] = $row; }
    echo json_encode(array_reverse($data)); // ส่งกลับแบบเรียงเวลาเก่า->ใหม่
    exit;
}

// 6. อัปเดต Automation - แก้ชื่อ column ให้ตรง DB (is_active)
if ($action == 'toggle_automation') {
    $auto_id = $_GET['auto_id'];
    $status = $_GET['status']; // 1 or 0
    $conn->query("UPDATE automations SET is_active = $status WHERE id = $auto_id");
    echo json_encode(["success" => true]);
    exit;
}
?>