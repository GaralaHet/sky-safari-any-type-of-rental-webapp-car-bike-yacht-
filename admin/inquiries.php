<?php
session_start();
require_once('../inc/db.php');

$pdo = getPDO();

// --- Handle Confirm/Reject actions ---
$message = '';
if (isset($_GET['action'], $_GET['id'])) {
    $id = (int) $_GET['id'];
    $action = $_GET['action'];

    if ($action === 'confirm') {
        $stmt = $pdo->prepare("UPDATE inquiries SET status = 'Confirmed' WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Inquiry #$id confirmed successfully.";
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE inquiries SET status = 'Rejected' WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Inquiry #$id rejected successfully.";
    }
}

// --- Fetch inquiries with user & plane details ---
$stmt = $pdo->query("
    SELECT i.*, u.name AS user_name, u.email AS user_email, p.name AS plane_name
    FROM inquiries i
    JOIN users u ON i.user_id = u.id
    JOIN planes p ON i.plane_id = p.id
    ORDER BY i.id DESC
");
$inquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Inquiries | Sky Safari Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8fafc;
            margin: 0;
        }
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
        .container {
            max-width: 1200px;
            margin: 40px auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 25px;
        }
        h2 {
            color: #0b3d91;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #0b3d91;
            color: white;
            text-align: left;
        }
        tr:hover {
            background: #f1f5f9;
        }
        .status {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .status.pending {
            background: #fee2e2;
            color: #b91c1c;
        }
        .status.confirmed {
            background: #dcfce7;
            color: #166534;
        }
        .status.rejected {
            background: #fee2e2;
            color: #dc2626;
        }
        .btn {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            margin-right: 5px;
        }
        .btn-confirm { background: #16a34a; }
        .btn-reject { background: #dc2626; }
        .btn-disabled { color: #666; }
        .message {
            background: #dcfce7;
            color: #166534;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        }
        footer {
            background: #0b3d91;
            color: #fff;
            text-align: center;
            padding: 10px;
            margin-top: 50px;
        }
    </style>
</head>
<body>

<header>
    <h1>Sky Safari Admin</h1>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="planes.php">Planes</a>
        <a href="inquiries.php">Inquiries</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Manage User Inquiries 🛫</h2>

    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Plane</th>
                <th>From</th>
                <th>To</th>
                <th>Date</th>
                <th>Time</th>
                <th>Persons</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($inquiries)): ?>
                <tr><td colspan="10" style="text-align:center; padding:20px;">No inquiries found.</td></tr>
            <?php else: ?>
                <?php foreach ($inquiries as $inq): ?>
                    <tr>
                        <td><?php echo $inq['id']; ?></td>
                        <td><?php echo htmlspecialchars($inq['user_name']); ?><br>
                            <small><?php echo htmlspecialchars($inq['user_email']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($inq['plane_name']); ?></td>
                     <td><?= htmlspecialchars($inq['route_from']); ?></td>
<td><?= htmlspecialchars($inq['route_to']); ?></td>

                        <td><?php echo htmlspecialchars($inq['date']); ?></td>
                        <td><?php echo htmlspecialchars($inq['time']); ?></td>
                        <td><?php echo htmlspecialchars($inq['persons']); ?></td>
                        <td>
                            <span class="status <?php echo strtolower($inq['status']); ?>">
                                <?php echo ucfirst($inq['status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if (strtolower($inq['status']) === 'pending'): ?>
                                <a href="?action=confirm&id=<?php echo $inq['id']; ?>" class="btn btn-confirm">Confirm</a>
                                <a href="?action=reject&id=<?php echo $inq['id']; ?>" class="btn btn-reject">Reject</a>
                            <?php else: ?>
                                <span class="btn-disabled">No action</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<footer>
    &copy; <?php echo date('Y'); ?> Sky Safari — Admin Panel
</footer>

</body>
</html>
