<?php
require_once('inc/header.php');
require_once('inc/db.php');

$pdo = getPDO();

// Ensure session exists and user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Fetch the logged-in user data
$user = $_SESSION['user'];

// Query user details fresh from DB (for up-to-date info)
$stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE id = ?");
$stmt->execute([$user['id']]);
$userData = $stmt->fetch();

if (!$userData) {
    echo "<p style='text-align:center; margin-top:50px;'>User data not found.</p>";
    require_once('inc/footer.php');
    exit;
}

// Fetch recent inquiries for this user
$stmt2 = $pdo->prepare("
    SELECT i.*, p.name AS plane_name
    FROM inquiries i
    JOIN planes p ON i.plane_id = p.id
    WHERE i.user_id = ?
    ORDER BY i.id DESC
    LIMIT 5
");
$stmt2->execute([$userData['id']]);
$inquiries = $stmt2->fetchAll();
?>

<div style="max-width: 1000px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <h2 style="color:#0b3d91; font-size:26px;">Welcome, <?php echo htmlspecialchars($userData['name']); ?> 👋</h2>

    <div style="display:flex; justify-content:space-between; flex-wrap:wrap; margin-top:25px;">
        <div style="background:#f4f7fb; border-radius:8px; padding:15px; width:48%;">
            <h3 style="color:#0b3d91; font-size:18px;">Your Information</h3>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($userData['name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($userData['email']); ?></p>
        </div>

        <div style="background:#f4f7fb; border-radius:8px; padding:15px; width:48%;">
            <h3 style="color:#0b3d91; font-size:18px;">Account Summary</h3>
            <p><strong>Total Inquiries:</strong> <?php echo count($inquiries); ?></p>
            <p><strong>Last Login:</strong> <?php echo date('Y-m-d H:i:s', $_SESSION['user']['last_login'] ?? time()); ?></p>
        </div>
    </div>

    <h3 style="color:#0b3d91; margin-top:40px;">Recent Inquiries</h3>
    <table style="width:100%; border-collapse:collapse; margin-top:10px;">
        <tr style="background:#0b3d91; color:#fff;">
            <th style="padding:10px;">Plane</th>
            <th style="padding:10px;">From</th>
            <th style="padding:10px;">To</th>
            <th style="padding:10px;">Date</th>
            <th style="padding:10px;">Time</th>
            <th style="padding:10px;">Persons</th>
            <th style="padding:10px;">Status</th>
        </tr>
        <?php if ($inquiries): ?>
            <?php foreach ($inquiries as $inq): ?>
                <tr style="text-align:center; background:#f9f9f9; border-bottom:1px solid #ddd;">
                    <td style="padding:8px;"><?php echo htmlspecialchars($inq['plane_name']); ?></td>
<td style="padding:8px;"><?php echo htmlspecialchars($inq['route_from']); ?></td>
<td style="padding:8px;"><?php echo htmlspecialchars($inq['route_to']); ?></td>

                    <td style="padding:8px;"><?php echo htmlspecialchars($inq['date']); ?></td>
                    <td style="padding:8px;"><?php echo htmlspecialchars($inq['time']); ?></td>
                    <td style="padding:8px;"><?php echo htmlspecialchars($inq['persons']); ?></td>
                    <td style="padding:8px;"><?php echo htmlspecialchars($inq['status']); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7" style="text-align:center; padding:20px;">No inquiries yet.</td></tr>
        <?php endif; ?>
    </table>
</div>

<?php require_once('inc/footer.php'); ?>
