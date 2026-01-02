<?php
require_once('inc/header.php');
require_once('inc/db.php');

$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            if ($user['role'] === 'admin') {
                header('Location: admin/index.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "All fields are required.";
    }
}
?>

<section style="background: url('images/login-bg.jpg') center/cover no-repeat; height: 40vh; display: flex; justify-content: center; align-items: center; color: #0b3d91; text-align: center;">
    <div>
        <h1 style="font-size: 42px; font-weight: bold;">User Login</h1>
        <p style="font-size: 18px;">Access your Sky Safari account</p>
    </div>
</section>

<section style="padding: 60px 0;">
    <div style="max-width: 500px; margin: 0 auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); padding: 30px;">
        <h2 style="text-align: center; font-size: 26px; font-weight: bold; color: #0b3d91; margin-bottom: 20px;">Login</h2>

        <?php if (!empty($error)): ?>
            <p style="color: red; text-align: center; font-weight: bold;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label style="display:block; margin-bottom:6px; font-weight:bold;">Email:</label>
            <input type="email" name="email" required style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px;">

            <label style="display:block; margin-bottom:6px; font-weight:bold;">Password:</label>
            <input type="password" name="password" required style="width:100%; padding:10px; margin-bottom:20px; border:1px solid #ccc; border-radius:5px;">

            <button type="submit" style="background-color:#0b3d91; color:#fff; padding:12px 20px; border:none; border-radius:5px; font-weight:bold; width:100%; cursor:pointer;">Login</button>
        </form>

        <p style="text-align:center; margin-top:15px;">Don't have an account? <a href="register.php" style="color:#0b3d91; text-decoration:none; font-weight:bold;">Register here</a></p>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>
