<?php
require_once('inc/header.php');
require_once('inc/db.php');

$pdo = getPDO();

// Check for ID
if (!isset($_GET['id'])) {
    header('Location: planes.php');
    exit;
}

$id = (int) $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM planes WHERE id = ?");
$stmt->execute([$id]);
$plane = $stmt->fetch();

if (!$plane) {
    echo "<p style='text-align:center; padding:40px;'>Plane not found.</p>";
    require_once('inc/footer.php');
    exit;
}

// Handle inquiry form submission
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }

    $user_id   = $_SESSION['user']['id'];
    $route_from = trim($_POST['route_from']);
    $route_to   = trim($_POST['route_to']);
    $date       = trim($_POST['date']);
    $time       = trim($_POST['time']);
    $persons    = (int) trim($_POST['persons']);
    $details    = trim($_POST['details']);

    if ($route_from && $route_to && $date && $time && $persons > 0) {
        $stmt = $pdo->prepare("
            INSERT INTO inquiries (user_id, plane_id, route_from, route_to, date, time, persons, message, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
        ");
        $stmt->execute([$user_id, $plane['id'], $route_from, $route_to, $date, $time, $persons, $details]);
        $message = "✅ Your inquiry for this plane has been submitted successfully!";
    } else {
        $error = "⚠️ All required fields must be filled!";
    }
}
?>

<section style="background: <?php echo !empty($plane['image']) ? "url('images/".htmlspecialchars($plane['image'])."') center/cover no-repeat" : '#0b3d91'; ?>; height: 45vh; display: flex; justify-content: center; align-items: center; color: #fff; text-align: center;">
    <div style="background: rgba(0,0,0,0.45); padding: 20px 30px; border-radius: 8px;">
        <h1 style="font-size: 38px; font-weight: bold;"><?php echo htmlspecialchars($plane['name']); ?></h1>
        <p style="font-size: 18px;"><?php echo htmlspecialchars($plane['category']); ?> — Capacity: <?php echo htmlspecialchars($plane['capacity']); ?></p>
    </div>
</section>

<section style="padding: 60px 0;">
    <div style="max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: start;">
        
        <!-- Plane Info -->
        <div style="background:#fff; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.1); overflow:hidden;">
            <?php if (!empty($plane['image'])): ?>
              <img src="images/<?php echo htmlspecialchars($plane['image']); ?>" alt="<?php echo $plane['name']; ?>" style="width:100%; height:250px; object-fit:cover;">
            <?php endif; ?>
            <div style="padding:20px;">
                <h2 style="font-size:24px; font-weight:bold; color:#0b3d91;"><?php echo htmlspecialchars($plane['name']); ?></h2>
                <p style="margin:10px 0; color:#555;"><?php echo nl2br(htmlspecialchars($plane['description'])); ?></p>
                <p style="font-weight:bold; color:#0b3d91;">Category: <?php echo htmlspecialchars($plane['category']); ?></p>
                <p style="font-weight:bold; color:#0b3d91;">Capacity: <?php echo htmlspecialchars($plane['capacity']); ?> passengers</p>
            </div>
        </div>

        <!-- Inquiry Form -->
        <div style="background:#fff; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.1); padding:25px;">
            <h3 style="font-size:22px; font-weight:bold; color:#0b3d91; margin-bottom:15px;">Send Reservation Inquiry</h3>

            <?php if ($message): ?>
                <p style="color:green; font-weight:bold; text-align:center;"><?php echo $message; ?></p>
            <?php elseif ($error): ?>
                <p style="color:red; font-weight:bold; text-align:center;"><?php echo $error; ?></p>
            <?php endif; ?>

            <form method="POST" action="">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">From (City/Airport):</label>
                <input type="text" name="route_from" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; margin-bottom:10px;">

                <label style="display:block; margin-bottom:6px; font-weight:bold;">To (City/Airport):</label>
                <input type="text" name="route_to" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; margin-bottom:10px;">

                <label style="display:block; margin-bottom:6px; font-weight:bold;">Date:</label>
                <input type="date" name="date" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; margin-bottom:10px;">

                <label style="display:block; margin-bottom:6px; font-weight:bold;">Time:</label>
                <input type="time" name="time" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; margin-bottom:10px;">

                <label style="display:block; margin-bottom:6px; font-weight:bold;">Number of Persons:</label>
                <input type="number" name="persons" required min="1" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; margin-bottom:10px;">

                <label style="display:block; margin-bottom:6px; font-weight:bold;">Additional Details (Optional):</label>
                <textarea name="details" rows="4" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; margin-bottom:15px;"></textarea>

                <button type="submit" style="background-color:#0b3d91; color:#fff; padding:12px 20px; border:none; border-radius:5px; font-weight:bold; cursor:pointer; width:100%;">Submit Inquiry</button>
            </form>
        </div>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>
