<?php
require_once('inc/header.php');
require_once('inc/db.php');

$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_SESSION['user'])) {
        $error = "You must be logged in to send an inquiry.";
    } else {
        $user_id = $_SESSION['user']['id'];
        $subject = trim($_POST['subject']);
        $message = trim($_POST['message']);

        if ($subject && $message) {
            $stmt = $pdo->prepare("INSERT INTO inquiries (user_id, plane_id, route_from, route_to, passengers, message, status) VALUES (?, 0, '-', '-', 0, ?, 'pending')");
            $stmt->execute([$user_id, $message]);
            $success = "Your inquiry has been sent successfully.";
        } else {
            $error = "Please fill all required fields.";
        }
    }
}
?>

<section style="background: url('images/contact-bg.jpg') center/cover no-repeat; height: 40vh; display: flex; justify-content: center; align-items: center; color: #fff; text-align: center;">
    <div>
        <h1 style="font-size: 42px; font-weight: bold;">Contact Us</h1>
        <p style="font-size: 18px;">We’re here to answer your questions and assist with your reservations.</p>
    </div>
</section>

<section style="padding: 60px 0;">
    <div style="max-width: 700px; margin: 0 auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); padding: 30px;">
        <h2 style="text-align: center; font-size: 26px; font-weight: bold; color: #0b3d91; margin-bottom: 20px;">Send Us an Inquiry</h2>

        <?php if (!empty($success)): ?>
            <p style="color: green; text-align: center; font-weight: bold;"><?php echo $success; ?></p>
        <?php elseif (!empty($error)): ?>
            <p style="color: red; text-align: center; font-weight: bold;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label style="display: block; margin-bottom: 6px; font-weight: bold;">Subject:</label>
            <input type="text" name="subject" required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px;">

            <label style="display: block; margin-bottom: 6px; font-weight: bold;">Message:</label>
            <textarea name="message" rows="5" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;"></textarea>

            <button type="submit" style="background-color: #0b3d91; color: #fff; padding: 12px 20px; border: none; border-radius: 5px; font-weight: bold; width: 100%; cursor: pointer; margin-top: 10px;">
                Submit Inquiry
            </button>
        </form>
    </div>
</section>

<?php require_once('inc/footer.php'); ?>
