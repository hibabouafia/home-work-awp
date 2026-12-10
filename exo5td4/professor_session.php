<?php
// full name: Guedouar Nora A3
session_start();

if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] != "prof") {
    header("Location: access_denied.php");
    exit();
}
?>
<html>
<head><title>session management</title></head>
<body>
<h2>welcome professor <?php echo htmlspecialchars($_SESSION["username"]); ?></h2>
</body>
</html>
