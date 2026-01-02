<?php require_once('inc/header.php'); ?>

<!-- Hero Section -->
<section style="background: url('images/plane-hero.jpg') center/cover no-repeat; height: 80vh; display: flex; justify-content: center; align-items: center; flex-direction: column; text-align: center; color: #0b3d91;">
    <h1 style="font-size: 48px; font-weight: bold; margin-bottom: 10px;">Welcome to Sky Safari</h1>
    <p style="font-size: 20px; max-width: 700px; margin: 0 auto;">Your luxury air travel partner — reserve private jets, helicopters, and more for any journey.</p>
</section>

<!-- About / Who We Are Section -->
<section style="padding: 60px 0; text-align: center;">
    <h2 style="font-size: 32px; font-weight: bold; margin-bottom: 20px; color: #333;">Who We Are</h2>
    <p style="max-width: 800px; margin: 0 auto; font-size: 18px; color: #555; line-height: 1.6;">
        Sky Safari is a luxury air travel service offering personalized plane reservations for business and leisure. 
        Choose from our premium fleet of aircrafts and enjoy seamless service from booking to takeoff. 
        Experience the freedom of flight with safety, comfort, and elegance.
    </p>
</section>

<!-- How It Works Section -->
<section style="background-color: #f8f8f8; padding: 60px 0;">
    <div style="max-width: 1100px; margin: 0 auto; text-align: center;">
        <h2 style="font-size: 32px; font-weight: bold; margin-bottom: 40px; color: #333;">How It Works</h2>
        <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 30px;">
            <div style="background: #fff; padding: 25px; border-radius: 8px; width: 300px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <img src="images/step1.png" alt="Step 1" style="width: 60px; margin-bottom: 15px;">
                <h3 style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">1. Browse Our Fleet</h3>
                <p style="color: #555; font-size: 16px;">Explore our wide range of aircrafts from private jets to helicopters to fit your travel needs.</p>
            </div>
            <div style="background: #fff; padding: 25px; border-radius: 8px; width: 300px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <img src="images/step2.png" alt="Step 2" style="width: 60px; margin-bottom: 15px;">
                <h3 style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">2. Send a Request</h3>
                <p style="color: #555; font-size: 16px;">Choose your preferred plane and send us your reservation request with trip details.</p>
            </div>
            <div style="background: #fff; padding: 25px; border-radius: 8px; width: 300px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <img src="images/step3.png" alt="Step 3" style="width: 60px; margin-bottom: 15px;">
                <h3 style="font-size: 20px; font-weight: bold; margin-bottom: 10px;">3. Admin Confirmation</h3>
                <p style="color: #555; font-size: 16px;">Our admin team reviews your request and confirms your flight details promptly.</p>
            </div>
        </div>
    </div>
</section>

<!-- Fleet Preview Section -->
<!-- Fleet Section -->
<section style="padding: 60px 0; text-align: center;">
    <h2 style="font-size: 32px; font-weight: bold; margin-bottom: 40px; color: #333;">Our Fleet</h2>

    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 40px; max-width: 1000px; margin: 0 auto;">
        
        <!-- Light Jet -->
        <div style="background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: 0.3s;">
            <img src="images/jet1.jpg" alt="Light Jet" style="width: 100%; height: 220px; object-fit: cover;">
            <div style="padding: 20px;">
                <h3 style="font-size: 22px; font-weight: bold; margin-bottom: 10px;">Light Jet</h3>
                <p style="color: #555; font-size: 15px; margin-bottom: 18px;">
                    Compact, fast, and perfect for short business or leisure trips.
                </p>
                <a href="planes.php?category=Light Jet" style="background-color:#0b3d91; color:#fff; padding:10px 20px; border-radius:5px; text-decoration:none; font-weight:bold;">View Planes</a>
            </div>
        </div>

        <!-- Private Jet -->
        <div style="background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: 0.3s;">
            <img src="images/pjet1.jpg" alt="Private Jet" style="width: 100%; height: 220px; object-fit: cover;">
            <div style="padding: 20px;">
                <h3 style="font-size: 22px; font-weight: bold; margin-bottom: 10px;">Private Jet</h3>
                <p style="color: #555; font-size: 15px; margin-bottom: 18px;">
                    Experience unparalleled luxury and comfort on our premium private jets.
                </p>
                <a href="planes.php?category=Private Jet" style="background-color:#0b3d91; color:#fff; padding:10px 20px; border-radius:5px; text-decoration:none; font-weight:bold;">View Planes</a>
            </div>
        </div>

        <!-- Regional Turboprop -->
        <div style="background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: 0.3s;">
            <img src="images/tprop1.jpg" alt="Regional Turboprop" style="width: 100%; height: 220px; object-fit: cover;">
            <div style="padding: 20px;">
                <h3 style="font-size: 22px; font-weight: bold; margin-bottom: 10px;">Regional Turboprop</h3>
                <p style="color: #555; font-size: 15px; margin-bottom: 18px;">
                    Ideal for short-distance group travel with comfort and efficiency.
                </p>
                <a href="planes.php?category=Regional Turboprop" style="background-color:#0b3d91; color:#fff; padding:10px 20px; border-radius:5px; text-decoration:none; font-weight:bold;">View Planes</a>
            </div>
        </div>

        <!-- Helicopter -->
        <div style="background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: 0.3s;">
            <img src="images/heli1.jpg" alt="Helicopter" style="width: 100%; height: 220px; object-fit: cover;">
            <div style="padding: 20px;">
                <h3 style="font-size: 22px; font-weight: bold; margin-bottom: 10px;">Helicopter</h3>
                <p style="color: #555; font-size: 15px; margin-bottom: 18px;">
                    Perfect for quick transfers and scenic aerial rides with style and speed.
                </p>
                <a href="planes.php?category=Helicopter" style="background-color:#0b3d91; color:#fff; padding:10px 20px; border-radius:5px; text-decoration:none; font-weight:bold;">View Planes</a>
            </div>
        </div>
    </div>
</section>

<!-- Join Us Section -->
<section style="background-color: #0b3d91; color: #fff; padding: 60px 0; text-align: center;">
    <h2 style="font-size: 32px; font-weight: bold; margin-bottom: 20px;">Join Sky Safari Today</h2>
    <p style="max-width: 700px; margin: 0 auto 30px; font-size: 18px;">Register and become part of our premium travel family. Enjoy priority reservations, exclusive access, and unmatched service.</p>
    <a href="register.php" style="background: #fff; color: #0b3d91; padding: 12px 24px; border-radius: 6px; font-weight: bold; text-decoration: none;">Get Started</a>
</section>

<?php require_once('inc/footer.php'); ?>
