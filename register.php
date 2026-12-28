
<?php
include "config/db.php";

$message = "";

if (isset($_POST['register'])) {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    if ($password != $confirm_password) {
        $message = "Passwords do not match!";
    }
    elseif (!in_array($role, ['shop_owner', 'supplier', 'customer'])) {
        $message = "Invalid account type";
    }
    else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $status = "pending";

        $sql = "INSERT INTO users
                (full_name, email, password, role, status)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $full_name,
            $email,
            $hashed_password,
            $role,
            $status
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Registration successful! Waiting for admin approval.";
        }
        else {
            $message = "Registration failed! Email may already exist.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FreshBloom - Register</title>
<link rel="stylesheet" href="assets/css/style.css">
    <style>
        

        body {
            background: linear-gradient(135deg, #ffe4ef, #fff5f8);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .register-container {
            background: white;
            width: 420px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
            text-align: center;
        }

        h1 {
            color: #d63384;
            margin-bottom: 10px;
        }

        h2 {
            color: #444;
            font-size: 20px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            text-align: left;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 7px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #d63384;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #d63384;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #a61e62;
        }

        .message {
            margin-bottom: 18px;
            color: #d00000;
            font-size: 14px;
        }

        .links {
            margin-top: 20px;
            font-size: 14px;
        }

        .links a {
            color: #d63384;
            text-decoration: none;
            font-weight: bold;
        }

    </style>
</head>

<body>

<div class="register-container">

     <div class="logo"> 
        
         <h1> FreshBloom</h1>
    </div>

    <h2>Create Your Account</h2>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST" action="">

        <label>Full Name:</label>
        <input type="text" name="full_name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required>

        <label>Account Type:</label>

        <select name="role" required>
            <option value="">Select Account Type</option>
            <option value="shop_owner">Shop Owner</option>
            <option value="supplier">Supplier</option>
            <option value="customer">Customer</option>
        </select>

        <button type="submit" name="register">Register</button>

    </form>

    <div class="links">
        Already have an account?
        <a href="login.php">Login</a>

        <br><br>

        <a href="index.php">Back to Home</a>
    </div>

</div>

</body>
</html>
