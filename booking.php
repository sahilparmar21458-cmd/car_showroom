<?php
// booking.php
require_once __DIR__ . "/db_connect.php";

// If you have login system, you can get username from session instead of hardcoding
// session_start();
// $username = $_SESSION['user_name'] ?? 'Guest';

$username = "pankaj"; // change this to dynamic if needed

$successMessage = "";
$errorMessage   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Safely read POST values
    $user_name       = htmlspecialchars(trim($_POST['user_name']       ?? ''), ENT_QUOTES, 'UTF-8');
    $user_email      = htmlspecialchars(trim($_POST['user_email']      ?? ''), ENT_QUOTES, 'UTF-8');
    $user_phone      = htmlspecialchars(trim($_POST['user_phone']      ?? ''), ENT_QUOTES, 'UTF-8');
    $car_id          = (int)($_POST['car_id']                           ?? 0);
    $pickup_location = htmlspecialchars(trim($_POST['pickup_location'] ?? ''), ENT_QUOTES, 'UTF-8');
    $drop_location   = htmlspecialchars(trim($_POST['drop_location']   ?? ''), ENT_QUOTES, 'UTF-8');
    $pickup_date     = $_POST['pickup_date']                            ?? '';
    $pickup_time     = $_POST['pickup_time']                            ?? '';
    $drop_date       = $_POST['drop_date']                              ?? '';
    $notes           = htmlspecialchars(trim($_POST['notes']           ?? ''), ENT_QUOTES, 'UTF-8');
    $status          = 'Pending';

    // Basic required-field validation
    if (
        $user_name === '' ||
        $user_email === '' ||
        $user_phone === '' ||
        $car_id === 0 ||
        $pickup_location === '' ||
        $drop_location === '' ||
        $pickup_date === '' ||
        $pickup_time === '' ||
        $drop_date === ''
    ) {
        $errorMessage = "Please fill in all required fields.";
    } else {
        // Prepare SQL insert
        $sql = "INSERT INTO bookings 
                (user_name, user_email, user_phone, car_id, pickup_location, drop_location, pickup_date, pickup_time, drop_date, notes, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            $errorMessage = "Database error: " . $conn->error;
        } else {
            // 3 x s, 1 x i, 7 x s => "sssisssssss"
            $stmt->bind_param(
                "sssisssssss",
                $user_name,
                $user_email,
                $user_phone,
                $car_id,
                $pickup_location,
                $drop_location,
                $pickup_date,
                $pickup_time,
                $drop_date,
                $notes,
                $status
            );

            if ($stmt->execute()) {
                $successMessage = "Your car has been booked successfully!";
                // Clear form after success
                $user_name = $user_email = $user_phone = $pickup_location = $drop_location = $pickup_date = $pickup_time = $drop_date = $notes = "";
                $car_id = 0;
            } else {
                $errorMessage = "Failed to save booking: " . $stmt->error;
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CARZ | Booking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f3f5fb;
            color: #222;
        }

        /* Header / Navbar */
        .navbar {
            width: 100%;
            background: #181920;
            color: #fff;
            padding: 14px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar .logo {
            font-weight: 700;
            font-size: 20px;
            letter-spacing: 1px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 24px;
            font-size: 14px;
        }

        .nav-links li {
            position: relative;
        }

        .nav-links a {
            text-decoration: none;
            color: #f0f0f0;
            transition: color 0.2s ease;
        }

        .nav-links a:hover {
            color: #1e90ff;
        }

        .nav-links .active > a {
            color: #1e90ff;
            font-weight: 600;
        }

        .nav-links .active::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 100%;
            height: 2px;
            background: #1e90ff;
            border-radius: 999px;
        }

        .nav-username {
            font-weight: 500;
            color: #f5f5f5;
        }

        .logout-btn {
            padding: 6px 14px;
            border-radius: 999px;
            border: 1px solid #ffffff33;
            background: transparent;
            color: #fff;
            cursor: pointer;
            font-size: 13px;
            transition: background 0.2s ease, border-color 0.2s ease, transform 0.1s ease;
        }

        .logout-btn:hover {
            background: #ff4c4c;
            border-color: #ff4c4c;
            transform: translateY(-1px);
        }

        /* Main wrapper */
        .page-wrapper {
            min-height: calc(100vh - 52px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }

        .booking-card {
            width: 480px;
            max-width: 100%;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.09);
            padding: 26px 24px 24px;
        }

        .booking-title {
            font-size: 22px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 4px;
        }

        .booking-subtitle {
            font-size: 13px;
            text-align: center;
            color: #777;
            margin-bottom: 18px;
        }

        .alert {
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }

        .alert-success {
            background: #e7f7ee;
            color: #0d7a3a;
            border: 1px solid #b9ebc5;
        }

        .alert-error {
            background: #fde8e8;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .form-group {
            margin-bottom: 12px;
            font-size: 13px;
        }

        .form-row {
            display: flex;
            gap: 10px;
        }

        .form-group label {
            display: block;
            margin-bottom: 4px;
            color: #444;
            font-weight: 500;
        }

        .form-control,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 9px 11px;
            border-radius: 8px;
            border: 1px solid #dde1ea;
            font-size: 13px;
            outline: none;
            transition: border 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
            background: #fafbff;
        }

        .form-control:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: #1e90ff;
            box-shadow: 0 0 0 3px rgba(30, 144, 255, 0.18);
            background: #ffffff;
        }

        .form-textarea {
            resize: vertical;
            min-height: 70px;
        }

        .btn-primary {
            width: 100%;
            border: none;
            padding: 11px 0;
            border-radius: 9px;
            background: #0066ff;
            color: #ffffff;
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            margin-top: 8px;
            transition: transform 0.1s ease, box-shadow 0.1s ease, background 0.15s ease;
            box-shadow: 0 10px 22px rgba(0, 102, 255, 0.4);
        }

        .btn-primary:hover {
            background: #0051d1;
            transform: translateY(-1px);
            box-shadow: 0 14px 26px rgba(0, 81, 209, 0.45);
        }

        .btn-primary:active {
            transform: translateY(0);
            box-shadow: 0 7px 16px rgba(0, 81, 209, 0.4);
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 10px 16px;
            }

            .nav-links {
                gap: 16px;
                font-size: 13px;
            }

            .booking-card {
                padding: 22px 18px 20px;
            }
        }

        @media (max-width: 600px) {
            .nav-links {
                flex-wrap: wrap;
                justify-content: flex-end;
                gap: 12px;
            }

            .form-row {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo">CARZ</div>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="cars.php">Cars</a></li>
        <li class="active"><a href="booking.php">Booking</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="reviews.php">Reviews</a></li>
        <li class="nav-username"><?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></li>
        <li>
            <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
        </li>
    </ul>
</header>

<main class="page-wrapper">
    <section class="booking-card">
        <h1 class="booking-title">Book Your Car</h1>
        <p class="booking-subtitle">Fill in the details below to reserve your vehicle.</p>

        <?php if ($successMessage): ?>
            <div class="alert alert-success">
                <?php echo $successMessage; ?>
            </div>
        <?php endif; ?>

        <?php if ($errorMessage): ?>
            <div class="alert alert-error">
                <?php echo $errorMessage; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="booking.php">
            <div class="form-group">
                <label for="user_name">Your Name *</label>
                <input
                    type="text"
                    id="user_name"
                    name="user_name"
                    class="form-control"
                    value="<?php echo htmlspecialchars($user_name ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="user_email">Email *</label>
                <input
                    type="email"
                    id="user_email"
                    name="user_email"
                    class="form-control"
                    value="<?php echo htmlspecialchars($user_email ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="user_phone">Phone *</label>
                <input
                    type="text"
                    id="user_phone"
                    name="user_phone"
                    class="form-control"
                    value="<?php echo htmlspecialchars($user_phone ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="car_id">Select Car *</label>
                <select id="car_id" name="car_id" class="form-select" required>
                    <option value="0">— Choose a Car —</option>
                    <option value="1" <?php if (($car_id ?? 0) == 1) echo 'selected'; ?>>Toyota Innova</option>
                    <option value="2" <?php if (($car_id ?? 0) == 2) echo 'selected'; ?>>Hyundai i20</option>
                    <option value="3" <?php if (($car_id ?? 0) == 3) echo 'selected'; ?>>Honda City</option>
                </select>
            </div>

            <div class="form-group">
                <label for="pickup_location">Pickup Location *</label>
                <input
                    type="text"
                    id="pickup_location"
                    name="pickup_location"
                    class="form-control"
                    value="<?php echo htmlspecialchars($pickup_location ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="drop_location">Drop-off Location *</label>
                <input
                    type="text"
                    id="drop_location"
                    name="drop_location"
                    class="form-control"
                    value="<?php echo htmlspecialchars($drop_location ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="pickup_date">Pickup Date *</label>
                    <input
                        type="date"
                        id="pickup_date"
                        name="pickup_date"
                        class="form-control"
                        value="<?php echo htmlspecialchars($pickup_date ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="pickup_time">Pickup Time *</label>
                    <input
                        type="time"
                        id="pickup_time"
                        name="pickup_time"
                        class="form-control"
                        value="<?php echo htmlspecialchars($pickup_time ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="drop_date">Drop-off Date *</label>
                <input
                    type="date"
                    id="drop_date"
                    name="drop_date"
                    class="form-control"
                    value="<?php echo htmlspecialchars($drop_date ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="notes">Notes (optional)</label>
                <textarea
                    id="notes"
                    name="notes"
                    class="form-textarea"
                    placeholder="Any special requests or details..."
                ><?php echo htmlspecialchars($notes ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <button type="submit" class="btn-primary">Book Now</button>
        </form>
    </section>
</main>

</body>
</html>
