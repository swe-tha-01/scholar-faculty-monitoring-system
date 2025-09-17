<?php
session_start();
include "db_conn.php";

if (isset($_POST['uname']) && isset($_POST['password'])) {

    function validate($data){
       $data = trim($data);
       $data = stripslashes($data);
       $data = htmlspecialchars($data);
       return $data;
    }

    $uname = validate($_POST['uname']);
    $pass = validate($_POST['password']);

    if (empty($uname)) {
        header("Location: index.php?error=<span style='color:blue;'><b>User Name is required</b></span>");
        exit();
    } else if (empty($pass)) {
        header("Location: index.php?error=<span style='color:blue;'><b>Password is required</b></span>");
        exit();
    } else {

        $sql = "SELECT * FROM users WHERE user_name='$uname'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);

            // Check if the password matches either the actual password or the reset code
            if ($row['password'] === $pass || $row['reset_code'] === $pass) {
                echo "Logged in!";
                $_SESSION['user_name'] = $row['user_name'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['id'] = $row['id'];
                header("Location: home.php");
                exit();
            } else {
                header("Location: index.php?error=<span style='color:red;'><b>Incorrect Password</b></span>");
                exit();
            }

        } else {
            header("Location: index.php?error=<span style='color:red;'><b>Incorrect User Name</b></span>");
            exit();
        }

    }

} else {
    header("Location: index.php");
    exit();
}
?>
