<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student Records</title>
    <!-- Optionally, you can link a CSS file here for styling -->
    <style>
        body{
            background:linear-gradient(to right,#ccff66,#339933);
        }
        form {
            background-color: #ffffff; /* Form background color */
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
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
<h2 style="text-align:center;color:white;">Delete Student Records</h2>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="rollno">Enter Roll No to delete:</label>
        <input type="text" id="rollno" name="rollno" required>
        <button type="submit" name="delete_button">Delete</button>
        <a href="2bcab.php">Previous</a>
       
    </form>
</body>
</html>
<?php
// Database connection parameters
$servername = "localhost"; // Change this if your database server is different
$username = "root"; // Change this to your database username
$password = ""; // Change this to your database password
$database = "project4"; // Change this to your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if delete button is clicked and roll number is provided
if(isset($_POST['delete_button']) && isset($_POST['rollno'])) {
    $rollno = $_POST['rollno'];
    $deleted = false; // Flag to track if any records are deleted
    
    // Start a transaction to ensure atomicity
    $conn->begin_transaction();

    // Delete records from each table separately
    $delete_student_basic = "DELETE FROM student_basic WHERE rollno = '$rollno'";
    $delete_attendance = "DELETE FROM attendance WHERE rollno = '$rollno'";
    $delete_semester1 = "DELETE FROM semester1 WHERE rollno = '$rollno'";
    $delete_semester2 = "DELETE FROM semester2 WHERE rollno = '$rollno'";
    $delete_semester3 = "DELETE FROM semester3 WHERE rollno = '$rollno'";
    $delete_semester4 = "DELETE FROM semester4 WHERE rollno = '$rollno'";

    // Execute each delete query
    $delete_queries = [$delete_student_basic, $delete_attendance, $delete_semester1, $delete_semester2, $delete_semester3, $delete_semester4];

    foreach($delete_queries as $delete_query) {
        if ($conn->query($delete_query) === TRUE) {
            $deleted = true; // Set flag to true if any record is deleted
        } else {
            $conn->rollback(); // Rollback if any query fails
            echo "Error deleting records: " . $conn->error;
            exit; // Stop further execution
        }
    }

    // Commit transaction if all queries succeed
    $conn->commit();
    
    // Display success message only if any record is deleted
    if($deleted) {
        echo "All records related to Roll No: $rollno have been deleted successfully.";
    }
}


// Close the connection
$conn->close();
?>
