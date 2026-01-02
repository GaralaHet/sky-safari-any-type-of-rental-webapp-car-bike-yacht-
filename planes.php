<?php
require_once('inc/header.php');
require_once('inc/db.php');

$pdo = getPDO();

// Filter by category if selected
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
if ($category) {
    $stmt = $pdo->prepare("SELECT * FROM planes WHERE category = ?");
    $stmt->execute([$category]);
    $planes = $stmt->fetchAll();
} else {
    $planes = $pdo->query("SELECT * FROM planes ORDER BY id DESC")->fetchAll();
}
?>

<section style="background: url('images/fleet-banner.jpg') center/cover no-repeat; height: 80vh; display: flex; justify-content: center; align-items: center; color: #fff; text-align: center;">
    <div>
        <h1 style="font-size: 40px; font-weight: bold;">Explore Our Aircraft Fleet</h1>
        <p style="font-size: 18px;">Choose from our premium aircraft — luxury, comfort, and style in every flight.</p>
    </div>
</section>

<section style="padding: 60px 0;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <h2 style="text-align:center; font-size:28px; font-weight:bold; color:#0b3d91; margin-bottom:40px;">Available Aircraft</h2>

        <?php if (empty($planes)): ?>
            <p style="text-align:center; font-weight:bold; color:#444;">No planes available at the moment.</p>
        <?php else: ?>
            <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap:25px;">
                <?php foreach ($planes as $plane): ?>
                    <div style="background:#fff; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.1); overflow:hidden;">
                        <?php if (!empty($plane['image'])): ?>
                          <img src="images/<?php echo htmlspecialchars($plane['image']); ?>" alt="<?php echo htmlspecialchars($plane['name']); ?>" style="width:100%; height:200px; object-fit:cover;">
                        <?php else: ?>
                          <div style="width:100%; height:200px; background:#f0f2f5; display:flex; align-items:center; justify-content:center; color:#999;">No image</div>
                        <?php endif; ?>
                        <div style="padding:18px;">
                            <h3 style="font-size:20px; font-weight:bold; color:#0b3d91;"><?php echo htmlspecialchars($plane['name']); ?></h3>
                            <p style="color:#555; margin:8px 0;"><?php echo htmlspecialchars($plane['category']); ?> • Capacity: <?php echo htmlspecialchars($plane['capacity']); ?></p>
                            <p style="color:#666; font-size:14px; margin-bottom:15px;"><?php echo htmlspecialchars(substr($plane['description'], 0, 80)); ?>...</p>
                            <a href="plane.php?id=<?php echo $plane['id']; ?>" style="display:inline-block; background-color:#0b3d91; color:#fff; padding:10px 18px; border-radius:5px; text-decoration:none; font-weight:bold;">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>
