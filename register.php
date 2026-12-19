
<?php
require_once "config/db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $age = (int)($_POST["age"] ?? 0);
    $gender = $_POST["gender"] ?? "";
    $blood_group = $_POST["blood_group"] ?? "";
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $address = trim($_POST["address"] ?? "");

    $validGroups = ["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"];
    $validGenders = ["Male", "Female", "Other"];

    if (
        $name === "" || $age < 18 || $age > 65 ||
        !in_array($gender, $validGenders, true) ||
        !in_array($blood_group, $validGroups, true) ||
        !preg_match('/^[0-9]{10,15}$/', $phone) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $address === ""
    ) {
        $message = "Please enter valid details in all fields.";
        $messageType = "error";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO donors
            (name, age, gender, blood_group, phone, email, address)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sisssss",
            $name,
            $age,
            $gender,
            $blood_group,
            $phone,
            $email,
            $address
        );

        if ($stmt->execute()) {
            $message = "Registration successful! Thank you for joining our donor community.";
            $messageType = "success";
        } else {
            $message = "Registration failed. Please try again.";
            $messageType = "error";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Registration | LifeFlow</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .registration-section {
            padding: 50px 20px;
            background: #fff0f1;
            min-height: 80vh;
        }

        .form-box {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .form-box h1 {
            color: #d7193f;
            text-align: center;
            margin-bottom: 10px;
        }

        .form-box > p {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
        }

        .form-group textarea {
            resize: vertical;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: #d7193f;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #a90f2d;
        }

        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
            text-align: center;
        }

        .success {
            background: #e3f8e8;
            color: #167333;
        }

        .error {
            background: #ffe5e5;
            color: #b00020;
        }
    </style>
</head>

<body>

<header>
    <div class="logo">🩸 LifeFlow</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="index.php#about">About</a>
        <a href="register.php">Become a Donor</a>
        <a href="blood_stock.php">Blood Stock</a>
        <a href="login.php" class="login-btn">Admin Login</a>
    </nav>
</header>

<section class="registration-section">

    <div class="form-box">

        <h1>Donor Registration</h1>

        <p>Register today and become part of our blood donation community.</p>

        <?php if ($message != ""): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Age</label>
                <input type="number" name="age" min="18" max="65" required>
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Blood Group</label>
                <select name="blood_group" required>
                    <option value="">Select Blood Group</option>
                    <option>A+</option>
                    <option>A-</option>
                    <option>B+</option>
                    <option>B-</option>
                    <option>AB+</option>
                    <option>AB-</option>
                    <option>O+</option>
                    <option>O-</option>
                </select>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" pattern="[0-9]{10,15}"
                    maxlength="15" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="3" required></textarea>
            </div>

            <button type="submit" class="submit-btn">
                Register as Donor
            </button>

        </form>

    </div>

</section>

<footer>
    <h3>LifeFlow - Blood Bank Management System</h3>
    <p>Donate Blood, Save Lives.</p>
</footer>

</body>
</html>
