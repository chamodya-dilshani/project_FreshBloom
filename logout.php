<?php 
session_start();

session_unset();
session_destroy();

header("Location:login.php");
exit();
?>

<html>
    <head>
        <title></title>
</head>
<body>
   
</body>
</html>

