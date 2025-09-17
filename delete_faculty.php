<?php
session_start(); // Start the session

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    // Database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "faculty_management";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get faculty name to delete
    $faculty_name = $_POST['faculty_name'];

    // Prepare and execute SQL query
    $sql = "DELETE FROM faculties WHERE faculty_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $faculty_name);
    $stmt->execute();

    // Check if any rows were affected (faculty name found)
    if ($stmt->affected_rows > 0) {
        $_SESSION['message'] = "Faculty deleted successfully"; // Store the message in session
    } else {
        $_SESSION['message'] = "Faculty not found"; // Store the "Not found" message in session
    }

    $stmt->close();
    $conn->close();

    // Redirect to prevent re-submission on page refresh
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Faculty</title>
    <style>
        body {
            background: linear-gradient(to right, #ccff66, #339933);
            text-align: center;
            font-family: Arial, sans-serif;
            color:white;
        }
        form {
            background-color: #ffffff; /* Form background color */
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            
            padding: 20px;
            text-align: left;
            margin: 20px auto; /* Center align */
            max-width: 500px;
            color:black;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: black;
        }
        input[type="text"],
        input[type="date"],
        input[type="email"],
        input[type="file"] {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            margin-bottom: 10px;
        }
        .button-group {
            display: flex;
            justify-content: space-between;
            width: 100%;
        }
        input[type="submit"] {
            background-color: blue; /* Change to desired color */
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: darkred; /* Change to desired color */
        }
        a {
            color: blue; /* Change to desired color */
            text-decoration: none;
            margin-top: 10px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <h2>Delete Faculty</h2>
    <form method="post">
        Enter Faculty ID: <input type="text" name="faculty_name" required>
        <div class="button-group">
            <a href="home.php">Previous</a>
            <input type="submit" name="delete" value="Delete">
        </div>
    </form>

    <?php
    // Check if there's a message stored in session
    if(isset($_SESSION['message'])) {
        echo $_SESSION['message']; // Display the message
        unset($_SESSION['message']); // Remove the message from session
    }
    ?>
</body>
</html>
