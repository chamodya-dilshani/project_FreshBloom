<?php
session_start();
include "config/db.php";

// Check supplier login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'supplier') {
    header("Location: login.php");
    exit();
}

$supplier_id = $_SESSION['user_id'];
$message = "";

// Update profile
if (isset($_POST['update_profile'])) {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);

    // Check duplicate email
    $check = mysqli_prepare($conn,
        "SELECT user_id FROM users WHERE email = ? AND user_id != ?"
    );

    mysqli_stmt_bind_param($check, "si", $email, $supplier_id);
    mysqli_stmt_execute($check);
    $result = mysqli_stmt_get_result($check);

    if (mysqli_num_rows($result) > 0) {
        $message = "This email is already used!";
    } else {

        $update = mysqli_prepare($conn,
            "UPDATE users SET full_name = ?, email = ? WHERE user_id = ?"
        );

        mysqli_stmt_bind_param($update, "ssi", $full_name, $email, $supplier_id);

        if (mysqli_stmt_execute($update)) {
            $_SESSION['full_name'] = $full_name;
            $message = "Profile updated successfully!";
            header("Location: supplier.php");
            exit();
        } else {
            $message = "Profile update failed!";
        }
    }
}

// Get supplier details
$sql = "SELECT full_name, email FROM users WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $supplier_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$supplier = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | FreshBloom</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            min-height: 100vh;
            padding: 40px 15px;
            color: #333;
        }

        .container {
            width: 100%;
            max-width: 550px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #c2185b;
            font-size: 32px;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
        }

        .profile-card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(194, 24, 91, 0.10);
        }

        .profile-card h2 {
            text-align: center;
            color: #c2185b;
            margin-bottom: 25px;
            font-size: 23px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #555;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 22px;
            border: 1px solid #e8cbd6;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #e91e63;
            box-shadow: 0 0 5px rgba(233, 30, 99, 0.15);
        }

        button {
            width: 100%;
            padding: 13px;
            background: #e91e63;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #c2185b;
        }

        .message {
            text-align: center;
            color: #c2185b;
            background: #fce4ec;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .back-link {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 18px;
            background: #fce4ec;
            color: #c2185b;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .back-link:hover {
            background: #f8bbd0;
        }

        @media (max-width: 600px) {
            .profile-card {
                padding: 25px 20px;
            }

            .header h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1> FreshBloom</h1>
        <p>Manage Your Supplier Account</p>
    </div>

    <div class="profile-card">

        <h2>My Supplier Profile</h2>

        <?php if ($message != "") { ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <form method="POST">

            <label>Full Name</label>

            <input
                type="text"
                name="full_name"
                value="<?php echo htmlspecialchars($supplier['full_name']); ?>"
                required
            >

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                value="<?php echo htmlspecialchars($supplier['email']); ?>"
                required
            >

            <button type="submit" name="update_profile">
                Update Profile
            </button>

        </form>

    </div>

    <a href="supplier.php" class="back-link">
        ← Back to Supplier Dashboard
    </a>

</div>

</body>
</html>