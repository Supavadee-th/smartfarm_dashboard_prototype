<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Devices</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="sidebar">
        <h2><i class="fas fa-leaf"></i> Smart Farm</h2>
        <a href="index.php" class="menu-link active">Devices</a>
        <a href="#" class="menu-link" style="opacity:0.5; cursor:not-allowed;">Dashboard</a>
        <a href="#" class="menu-link" style="opacity:0.5; cursor:not-allowed;">Automations</a>
    </div>

    <div class="content">
        <div class="header">
            <h1>My Devices</h1>
            <button class="btn-primary">+ New Device</button>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Device Name</th>
                        <th>Token</th>
                        <th>Last Active</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $conn = new mysqli("localhost", "root", "", "smart_farm_db");
                    $result = $conn->query("SELECT * FROM devices");
                    while($row = $result->fetch_assoc()):
                    ?>
                    <tr style="cursor:pointer;" onclick="window.location='dashboard.php?id=<?php echo $row['id']; ?>'">
                        <td>
                            <span class="status-dot <?php echo ($row['status']=='offline')?'offline':''; ?>"></span>
                            <?php echo ucfirst($row['status']); ?>
                        </td>
                        <td><strong><?php echo $row['device_name']; ?></strong></td>
                        <td style="font-family:monospace; color:#888;">
                            <?php echo substr($row['auth_token'], 0, 8); ?>...
                        </td>
                         <td style="font-size:0.8em; color:#aaa;">
                            <?php echo $row['last_active']; ?>
                        </td>
                        <td><i class="fas fa-chevron-right"></i></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>