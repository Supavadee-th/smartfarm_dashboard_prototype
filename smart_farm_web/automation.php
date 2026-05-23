<?php 
$id = $_GET['id'] ?? 1; 
$conn = new mysqli("localhost", "root", "", "smart_farm_db");
$result = $conn->query("SELECT * FROM automations WHERE device_id = $id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Automations</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div id="toast-container"></div>
    
    <div class="sidebar">
        <h2><i class="fas fa-leaf"></i> Smart Farm</h2>
        <a href="index.php" class="menu-link">Devices</a>
        <a href="dashboard.php?id=<?php echo $id; ?>" class="menu-link">Dashboard</a>
        <a href="#" class="menu-link active">Automations</a>
    </div>

    <div class="content">
        <div class="header">
            <h1>Automations Setting</h1>
            <button class="btn-primary">+ Create</button>
        </div>

        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <div class="card" style="display:flex; justify-content:space-between; align-items:center;">
                <div style="display:flex; align-items:center; gap:15px;">
                    <div style="width:40px; height:40px; background:#333; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#FFC107;">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div>
                        <h3 style="margin:0; font-size:1rem;"><?php echo $row['alert_name']; ?></h3>
                        <small style="color:#888;"><?php echo $row['condition_text']; ?></small>
                    </div>
                </div>
                
                <label class="switch <?php echo ($row['is_active'])?'on':''; ?>" 
                       onclick="toggleAuto(<?php echo $row['id']; ?>, this)">
                    <?php echo ($row['is_active'])?'ON':'OFF'; ?>
                </label>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color:#888;">No automations found for this device.</p>
        <?php endif; ?>
    </div>

    <script>
        function toggleAuto(autoId, el) {
            const isOning = el.classList.contains('on');
            const newStatus = isOning ? 0 : 1;

            if(newStatus) {
                el.classList.add('on');
                el.innerText = 'ON';
            } else {
                el.classList.remove('on');
                el.innerText = 'OFF';
            }

            fetch(`api.php?action=toggle_automation&auto_id=${autoId}&status=${newStatus}`)
                .then(res => res.json())
                .then(data => {
                    const box = document.createElement('div');
                    box.className = 'toast show';
                    box.innerHTML = `<i class="fas fa-save"></i> Saved`;
                    document.getElementById('toast-container').appendChild(box);
                    setTimeout(() => box.remove(), 2000);
                });
        }
    </script>
</body>
</html>