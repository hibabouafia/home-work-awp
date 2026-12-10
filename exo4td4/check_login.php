<?php
// full name:Noussaiba bouabdallah et Bouchra Benhocine a1
$dbLocalhost = mysqli_connect("localhost", "root", "", "attendance")
or die("could not connect: " . mysqli_connect_error());

$username = mysqli_real_escape_string($dbLocalhost, $_POST["username"]);
$password = $_POST["password"];

$dbRecords = mysqli_query($dbLocalhost, "SELECT * FROM user_account WHERE username = '$username'")
or die("problem reading table: " . mysqli_error($dbLocalhost));

if (mysqli_num_rows($dbRecords) == 1) {
    $row = mysqli_fetch_assoc($dbRecords);
    if (password_verify($password, $row["password"])) {
        session_start();
        session_regenerate_id(true);
        $_SESSION["user_id"] = $row["user_id"];
        $_SESSION["username"] = $row["username"];
        $_SESSION["role"] = $row["role"];

        if ($row["role"] == "student") {
            header("Location: student.php");
        } else if ($row["role"] == "prof") {
            header("Location: professor.php");
        } else {
            header("Location: admin.php");
        }
        exit();
    }
}
echo "<p>incorrect username or password</p>";
echo "<a href='login.php'>try again</a>";
?>
