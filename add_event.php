<?php
session_start();
include "config/db.php";

// Check Shop Owner login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'shop_owner') {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['user_id'];
$message = "";

// Add Event Plan
if (isset($_POST['add_event'])) {

    $event_name = trim($_POST['event_name']);
    $event_date = $_POST['event_date'];
    $flower_requirements = trim($_POST['flower_requirements']);
    $estimated_quantity = (int)$_POST['estimated_quantity'];
    $notes = trim($_POST['notes']);

    if (
        empty($event_name) ||
        empty($event_date) ||
        empty($flower_requirements) ||
        $estimated_quantity <= 0
    ) {
        $message = "Please enter valid event details!";
    } else {

        $sql = "INSERT INTO event_orders
                (shop_owner_id, event_name, event_date,
                 flower_requirements, estimated_quantity, notes)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "isssis",
                $shop_owner_id,
                $event_name,
                $event_date,
                $flower_requirements,
                $estimated_quantity,
                $notes
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Event plan added successfully!";
            } else {
                $message = "Event plan could not be added!";
            }

            mysqli_stmt_close($stmt);

        } else {
            $message = "Database query error!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Event Plan - FreshBloom</title>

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
            background: white;
            width: 100%;
            max-width: 600px;
            margin: auto;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
        }

        h1 {
            text-align: center;
            color: #b52b70;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
            background: white;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        input:focus, textarea:focus {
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
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #a61e62;
        }

        .message {
            text-align: center;
            color: #b52b70;
            background: #fff0f6;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #d63384;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            color: #a61e62;
        }

        @media (max-width: 600px) {
            .container {
                padding: 25px 20px;
            }
        }
        .logo img {
             width: 100px;
             height: auto;
            display: block;
        }
    </style>

</head>

<body>

    <div class="container">

        <h1> FreshBloom</h1>
    </div>
    

        <p class="subtitle">Event-Based Bulk Order Planning</p>

        <?php if ($message != "") { ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <form method="POST">

            <label>Event Name:</label>

            <input
                type="text"
                name="event_name"
                placeholder="Example: Wedding Ceremony"
                required
            >

            <label>Event Date:</label>

            <input
                type="date"
                name="event_date"
                min="<?php echo date('Y-m-d'); ?>"
                required
            >

            <label>Flower Requirements:</label>

            <textarea
                name="flower_requirements"
                placeholder="Enter required flower types and details..."
                required
            ></textarea>

            <label>Estimated Total Quantity:</label>

            <input
                type="number"
                name="estimated_quantity"
                min="1"
                placeholder="Enter estimated flower quantity"
                required
            >

            <label>Additional Notes:</label>

            <textarea
                name="notes"
                placeholder="Enter any additional details (optional)"
            ></textarea>

            <button type="submit" name="add_event">
                Save Event Plan
            </button>

        </form>

        <a href="shop_owner_dashbord.php" class="back-link">
            ← Back to Shop Owner Dashboard
        </a>

    </div>

</body>
</html>
