<?php
session_start();
require_once('../inc/db.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$pdo = getPDO();

// Handle add / delete plane actions
$message = "";

// ADD PLANE
if (isset($_POST['add_plane'])) {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $capacity = (int) trim($_POST['capacity']);
    $description = trim($_POST['description']);

    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $image = 'plane_' . time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/" . $image);
    }

    $stmt = $pdo->prepare("INSERT INTO planes (name, category, capacity, description, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $category, $capacity, $description, $image]);
    $message = "✅ Plane added successfully.";
}

// DELETE PLANE
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    // remove image file if exists
    $stmt_img = $pdo->prepare("SELECT image FROM planes WHERE id = ?");
    $stmt_img->execute([$id]);
    $row_img = $stmt_img->fetch();
    if ($row_img && !empty($row_img['image']) && file_exists("../images/" . $row_img['image'])) {
        @unlink("../images/" . $row_img['image']);
    }

    $pdo->prepare("DELETE FROM planes WHERE id = ?")->execute([$id]);
    $message = "❌ Plane deleted successfully.";
}

// FETCH ALL PLANES
$planes = $pdo->query("SELECT * FROM planes ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Planes | Sky Safari Admin</title>
</head>
<body style="font-family:sans-serif;margin:0;background:#f8fafc;color:#222;">

  <!-- Header -->
  <div style="background:#0b3d91;color:white;padding:15px 30px;display:flex;justify-content:space-between;align-items:center;">
    <h2 style="margin:0;">Sky Safari Admin</h2>
    <div>
      <a href="index.php" style="color:white;text-decoration:none;margin-right:20px;">Dashboard</a>
      <a href="inquiries.php" style="color:white;text-decoration:none;margin-right:20px;">Inquiries</a>
      <a href="../logout.php" style="color:white;text-decoration:none;">Logout</a>
    </div>
  </div>

  <div style="max-width:1100px;margin:40px auto;padding:20px;">
    <h2 style="color:#0b3d91;">Manage Planes ✈️</h2>
    <?php if ($message): ?>
      <p style="color:green;font-weight:bold;"><?php echo $message; ?></p>
    <?php endif; ?>

    <!-- Add Plane Form -->
    <form method="POST" enctype="multipart/form-data" style="background:#fff;padding:20px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.1);margin-bottom:30px;">
      <h3 style="color:#0b3d91;">Add New Plane</h3>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:15px;margin-top:10px;">
        <input type="text" name="name" placeholder="Plane Name" required style="padding:10px;border:1px solid #ccc;border-radius:4px;">
        <select name="category" required style="padding:10px;border:1px solid #ccc;border-radius:4px;">
          <option value="">Select Category</option>
          <option value="Light Aircraft">Light Aircraft</option>
          <option value="Private Jet">Private Jet</option>
          <option value="Regional Turboprop">Regional Turboprop</option>
          <option value="Helicopter">Helicopter</option>
        </select>
        <input type="number" name="capacity" placeholder="Capacity (passengers)" required style="padding:10px;border:1px solid #ccc;border-radius:4px;">
        <input type="file" name="image" accept="image/*" style="padding:8px;border:1px solid #ccc;border-radius:4px;">
      </div>
      <textarea name="description" rows="3" placeholder="Description" style="width:100%;margin-top:10px;padding:10px;border:1px solid #ccc;border-radius:4px;"></textarea>
      <button type="submit" name="add_plane" style="margin-top:10px;padding:10px 20px;background:#0b3d91;color:#fff;border:none;border-radius:4px;cursor:pointer;">Add Plane</button>
    </form>

    <!-- Plane List -->
    <h3 style="color:#0b3d91;">All Planes</h3>
    <table border="1" cellspacing="0" cellpadding="8" width="100%" style="border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;">
      <tr style="background:#0b3d91;color:white;text-align:left;">
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Category</th>
        <th>Capacity</th>
        <th>Description</th>
        <th>Action</th>
      </tr>
      <?php foreach ($planes as $plane): ?>
        <tr>
          <td><?php echo $plane['id']; ?></td>
          <td>
            <?php if (!empty($plane['image'])): ?>
              <img src="../images/<?php echo htmlspecialchars($plane['image']); ?>" width="80" height="50" style="object-fit:cover;">
            <?php else: ?>
              <span style="color:#888;">No image</span>
            <?php endif; ?>
          </td>
          <td><?php echo htmlspecialchars($plane['name']); ?></td>
          <td><?php echo htmlspecialchars($plane['category']); ?></td>
          <td><?php echo htmlspecialchars($plane['capacity']); ?></td>
          <td style="max-width:300px;"><?php echo htmlspecialchars($plane['description']); ?></td>
          <td>
            <a href="?delete=<?php echo $plane['id']; ?>" onclick="return confirm('Delete this plane?')" style="color:red;">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <!-- Footer -->
  <div style="background:#0b3d91;color:#fff;text-align:center;padding:10px;margin-top:40px;">
    <p>© <?php echo date('Y'); ?> Sky Safari — Admin Panel</p>
  </div>

</body>
</html>
