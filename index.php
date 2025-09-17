<?php
session_start();
require_once('db.php');

// ----- ส่วนจัดการข้อมูล ----- //

// 1. ตรวจสอบการล็อกอิน
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];

// 2. ดึงข้อมูล log ล่าสุด 10 รายการเพื่อมาแสดงผลตอนเปิดหน้าครั้งแรก
$result = $conn->query("SELECT * FROM door_logs ORDER BY timestamp DESC LIMIT 10");
$logs = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - IoT Door Control</title>
    
    <link rel="stylesheet" href="templatemo-nexus-style.css">
    
    <style>
        .iot-control-container {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            padding: 40px;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            backdrop-filter: blur(10px);
            clip-path: polygon(20px 0%, 100% 0%, 100% calc(100% - 20px), calc(100% - 20px) 100%, 0% 100%, 0% 20px);
        }
        .iot-control-container h1 {
            font-size: clamp(2.5rem, 6vw, 3.5rem);
            font-weight: 900;
            margin-bottom: 2rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            background: linear-gradient(135deg, var(--primary-cyan), var(--primary-purple));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 15px var(--primary-cyan));
        }
        #status {
            font-size: 1.2rem;
            color: var(--text-secondary);
            margin-top: 2rem;
            font-weight: 300;
            min-height: 25px;
            transition: color 0.3s ease;
        }
        .logout-link {
             margin-top: 2.5rem;
        }
        .logout-link a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        .logout-link a:hover {
            color: var(--primary-orange);
            text-shadow: 0 0 10px var(--primary-orange);
        }
        
        /* สไตล์สำหรับตาราง Log */
        .logs-container {
            margin-top: 3rem;
            text-align: left;
        }
        .logs-container h2 {
            color: var(--primary-cyan);
            text-align: center;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 1rem;
            background: rgba(0,0,0,0.2);
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border-color);
        }
        th {
            background: rgba(0, 255, 255, 0.05);
            color: var(--primary-cyan);
            font-weight: 600;
        }
        tbody tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }
    </style>
</head>

<body>
    <div class="cyber-bg">
        <div class="cyber-gradient"></div>
        <div class="grid-overlay"><div class="grid-lines"></div><div class="grid-glow"></div></div>
        <div class="particles"></div><div class="orb orb1"></div><div class="orb orb2"></div><div class="orb orb3"></div><div class="scanlines"></div>
    </div>
    <nav>
        <div class="nav-container">
            <a href="#" class="logo">IoT CTRL</a>
        </div>
    </nav>
    
    <main>
        <section class="hero">
            <div class="hero-container">

                <div class="iot-control-container">
                    <h1>ยินดีต้อนรับ, <?= htmlspecialchars($username) ?> 👋</h1>
                    <div class="hero-buttons">
                        <button class="btn-primary" onclick="sendCommand('open')">🚪 เปิดประตู</button>
                        <button class="btn-secondary" onclick="sendCommand('close')">🔒 ปิดประตู</button>
                    </div>
                    <p id="status">เลือกคำสั่ง...</p>

                    <div class="logs-container">
                        <h2>📜 ประวัติล่าสุด</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>การกระทำ</th>
                                    <th>เวลา</th>
                                </tr>
                            </thead>
                            <tbody id="logs-table-body">
                                <?php if ($logs): ?>
                                    <?php foreach ($logs as $index => $log): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= $log['action'] === 'open' ? '🚪 เปิด' : '🔒 ปิด' ?></td>
                                            <td><?= $log['timestamp'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3">ไม่มีข้อมูล</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <p class="logout-link"><a href="logout.php">ออกจากระบบ</a></p>
                </div>

            </div>
        </section>
    </main>

    <script src="templatemo-nexus-scripts.js"></script>
    <script src="script.js"></script>
</body>
</html>