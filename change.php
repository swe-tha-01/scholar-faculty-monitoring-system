<?php
session_start();

// Database connection parameters
$sname = "localhost";
$uname = "root";
$password = "";
$db_name = "test_db";

// Create connection
$conn = new mysqli($sname, $uname, $password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to sanitize user input
function sanitizeInput($input) {
    return htmlspecialchars(trim($input));
}

// Function to display error message
function displayError($message) {
    echo '<div style="color: red;">' . $message . '</div>';
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $currentPassword = sanitizeInput($_POST["current-password"]);
    $newPassword = sanitizeInput($_POST["new-password"]);
    $confirmPassword = sanitizeInput($_POST["confirm-password"]);

    // Validate input
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        displayError("All fields are required.");
    } elseif ($newPassword != $confirmPassword) {
        displayError("New password and confirm password do not match.");
    } else {
        // Retrieve user ID from session
        if (isset($_SESSION['user_id'])) {
            $userId = $_SESSION['user_id'];

            // Check if the current password matches the one stored in the database
            $currentPassword = md5($currentPassword); // Assuming passwords are stored encrypted
            $sql = "SELECT * FROM users WHERE id = $userId AND password = '$currentPassword'";
            $result = $conn->query($sql);

            if ($result) {
                if ($result->num_rows == 1) {
                    // Update password
                    $newPassword = md5($newPassword); // Encrypt new password
                    $updateSql = "UPDATE users SET password = '$newPassword' WHERE id = $userId";
                    if ($conn->query($updateSql) === TRUE) {
                        echo "Password updated successfully";
                    } else {
                        displayError("Error updating password: " . $conn->error);
                    }
                } else {
                    displayError("Current password is incorrect.");
                }
            } else {
                displayError("Query error: " . $conn->error);
            }
        } else {
            displayError("User session not found. Please login again.");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Change</title>
</head>
<body>
    <h2>Password Change</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="current-password">Current Password:</label><br>
        <input type="password" id="current-password" name="current-password"><br>

        <label for="new-password">New Password:</label><br>
        <input type="password" id="new-password" name="new-password"><br>

        <label for="confirm-password">Confirm New Password:</label><br>
        <input type="password" id="confirm-password" name="confirm-password"><br>

        <input type="submit" value="Change Password">
    </form>

    <!-- Display errors -->
    <?php if ($_SERVER["REQUEST_METHOD"] == "POST") { ?>
        <?php if (isset($errorMessage)) { ?>
            <div style="color: red;"><?php echo $errorMessage; ?></div>
        <?php } ?>
    <?php } ?>

</body>
</html>

<?php
// Close connection
$conn->close();
?>
