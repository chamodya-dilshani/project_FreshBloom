 
<?php
session_start();
include "config/db.php";

$message = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            if ($user['status'] == 'approved') {

                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] == 'admin') {
                    header("Location: admin_dashbord.php");
                } elseif ($user['role'] == 'shop_owner') {
                    header("Location: shop_owner_dashbord.php");
                } elseif ($user['role'] == 'supplier') {
                    header("Location: supplier.php");
                } elseif ($user['role'] == 'customer') {
                    header("Location: customer.php");
                }

                exit();

            } else {
                $message = "Your account is not approved yet.";
            }

        } else {
            $message = "Incorrect password!";
        }

    } else {
        $message = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshBloom - Login</title>


<link rel="stylesheet" href="assets/css/style.css">

    <style>
       

        body {
            background: linear-gradient(135deg, #ffe4ef, #fff5f8);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background: white;
            width: 380px;
            padding: 40px;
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

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 7px;
        }

        input:focus {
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
            color: #d00000;
            margin-bottom: 15px;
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

<div class="login-container">

 <div class="logo"> 
        
         <h1> FreshBloom</h1>
    </div>

   
    <h2>Login to Your Account</h2>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST" action="">

        <label>Email Address:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Login</button>

    </form>

    <div class="links">
        Don't have an account?
        <a href="register.php">Register</a>
        <br><br>
        <a href="index.php">Back to Home</a>
    </div>

</div>

</body>
</html>
