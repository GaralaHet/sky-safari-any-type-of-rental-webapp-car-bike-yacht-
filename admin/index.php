

<?php
session_start();
require_once('../inc/db.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$pdo = getPDO();

// Fetch dashboard counts
$totalPlanes = $pdo->query("SELECT COUNT(*) FROM planes")->fetchColumn();
$totalInquiries = $pdo->query("SELECT COUNT(*) FROM inquiries")->fetchColumn();
$pendingInquiries = $pdo->query("SELECT COUNT(*) FROM inquiries WHERE status = 'pending'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <style>
     header {
            background: #0b3d91;
            color: #fff;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 {
            margin: 0;
            font-size: 22px;
            letter-spacing: 0.5px;
        }
        header nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 20px;
            font-weight: bold;
        }
        header nav a:hover {
            text-decoration: underline;
        }
  </style>
  <title>Admin Dashboard | Sky Safari</title>
</head>
<body style="font-family:sans-serif;margin:0;background:#f8fafc;color:#222;">

  <!-- Header -->
  <div style="background:#0b3d91;color:white;padding:15px 30px;display:flex;justify-content:space-between;align-items:center;">
    <h2 style="margin:0;">Sky Safari Admin</h2>
    <div>
      <a href="planes.php" style="color:white;text-decoration:none;margin-right:20px;">Planes</a>
      <a href="inquiries.php" style="color:white;text-decoration:none;margin-right:20px;">Inquiries</a>
      <a href="../logout.php" style="color:white;text-decoration:none;">Logout</a>
    </div>
  </div>

  <!-- Dashboard Content -->
  <div style="max-width:1000px;margin:40px auto;padding:20px;">
<h2 style="color:#0b3d91;">Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?> 👋</h2>
    <p style="color:#555;">Here's an overview of your system performance today.</p>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;margin-top:30px;">

      <div style="background:#fff;padding:25px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.1);text-align:center;">
        <h3 style="color:#0b3d91;margin:0;">Total Planes</h3>
        <p style="font-size:2em;margin-top:10px;"><?php echo $totalPlanes; ?></p>
      </div>

      <div style="background:#fff;padding:25px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.1);text-align:center;">
        <h3 style="color:#0b3d91;margin:0;">Total Inquiries</h3>
        <p style="font-size:2em;margin-top:10px;"><?php echo $totalInquiries; ?></p>
      </div>

      <div style="background:#fff;padding:25px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.1);text-align:center;">
        <h3 style="color:#0b3d91;margin:0;">Pending Inquiries</h3>
        <p style="font-size:2em;margin-top:10px;"><?php echo $pendingInquiries; ?></p>
      </div>

    </div>
  </div>

  <!-- Footer -->
  <div style="background:#0b3d91;color:#fff;text-align:center;padding:10px;margin-top:40px;">
    <p>© 2025 Sky Safari — Admin Panel</p>
  </div>

</body>
</html>
