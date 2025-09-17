<?php
// Include database connection file
include_once "db_conn.php";

// Function to generate a random reset code
function generateResetCode($length = 10) {
    return substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length);
}

// Function to send reset code to user's email
function sendResetCode($email, $resetCode) {
    // You would implement your email sending logic here
    // For demonstration purposes, we'll just echo the reset code
    echo "Reset code: $resetCode";
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];

    // Check if email exists in database
    $query = "SELECT * FROM users WHERE email = '$email'";
    echo "Query: $query"; // Debugging output
    $result = mysqli_query($conn, $query);

    if (!$result) {
        // Error handling for database query
        echo "Error: " . mysqli_error($conn);
    } else {
        echo "Rows: " . mysqli_num_rows($result); // Debugging output
        if (mysqli_num_rows($result) == 1) {
            // Generate reset code
            $resetCode = generateResetCode();

            // Update database with reset code
            $updateQuery = "UPDATE users SET reset_code = '$resetCode' WHERE email = '$email'";
            $updateResult = mysqli_query($conn, $updateQuery);

            if (!$updateResult) {
                // Error handling for update query
                echo "Error updating reset code: " . mysqli_error($conn);
            } else {
                // Send reset code to user's email
                sendResetCode($email, $resetCode);
                echo "Reset code sent to your email.";
            }
        } else {
            echo "Email not found.";
        }
    }
}
?>


