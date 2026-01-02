<?php
require_once('inc/header.php');
require_once('inc/db.php');

$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($name && $email && $password) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->execute([$name, $email, $hash]);
            $success = "Registration successful! You can now log in.";
        }
    } else {
        $error = "All fields are required.";
    }
}
?>

<section style="background: url('images/register-bg.jpg') center/cover no-repeat; height: 40vh; display: flex; justify-content: center; align-items: center; color: #fff; text-align: center;">
    <div>
        <h1 style="font-size: 42px; font-weight: bold;">Create an Account</h1>
        <p style="font-size: 18px;">Join Sky Safari to start reserving planes</p>
    </div>
</section>

<section style="padding: 60px 0;">
    <div style="max-width: 500px; margin: 0 auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); padding: 30px;">
        <h2 style="text-align: center; font-size: 26px; font-weight: bold; color: #0b3d91; margin-bottom: 20px;">Register</h2>

        <?php if (!empty($success)): ?>
            <p style="color: green; text-align: center; font-weight: bold;"><?php echo $success; ?></p>
        <?php elseif (!empty($error)): ?>
            <p style="color: red; text-align: center; font-weight: bold;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label style="display:block; margin-bottom:6px; font-weight:bold;">Full Name:</label>
            <input type="text" name="name" required style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px;">

            <label style="display:block; margin-bottom:6px; font-weight:bold;">Email:</label>
            <input type="email" name="email" required style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px;">

            <label style="display:block; margin-bottom:6px; font-weight:bold;">Password:</label>
            <input type="password" name="password" required style="width:100%; padding:10px; margin-bottom:20px; border:1px solid #ccc; border-radius:5px;">

            <button type="submit" style="background-color:#0b3d91; color:#fff; padding:12px 20px; border:none; border-radius:5px; font-weight:bold; width:100%; cursor:pointer;">Register</button>
        </form>

        <p style="text-align:center; margin-top:15px;">Already have an account? <a href="login.php" style="color:#0b3d91; text-decoration:none; font-weight:bold;">Login here</a></p>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>
