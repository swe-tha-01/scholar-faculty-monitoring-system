<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Informations</title>
    <style>
        /* Add CSS for table margin and border */
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px; /* Adjust margin as needed */
            border: 2px solid black; /* Add black border */
        }

        th, td {
            border: 1px solid black; /* Add black border to table cells */
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2; /* Light gray background for table header */
        }

        .previous-button {
            position: absolute;
            left: 10px;
            top: 10px;
        }
    </style>
    
</head>
<body>
    <div class="container">
        <h2 style="text-align:center;">Student Informations</h2>
        <button class="previous-button" onclick="window.location.href = '2bcab.php';">Previous</button>

        <?php
        // Step 1: Establish connection to your database
        $servername = "localhost"; // Change this to your database server name if it's different
        $username = "root"; // Change this to your database username
        $password = ""; // Change this to your database password
        $dbname = "project4"; // Change this to your database name

        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Step 2: Retrieve information from the database
        if(isset($_POST['rollno']) && isset($_POST['name'])) {
            $rollno = $_POST['rollno']; // Assuming you are posting roll number from your form
            $name = $_POST['name']; // Assuming you are posting student name from your form

            // Assuming you want to retrieve information based on roll number
            $sql = "SELECT * FROM student_basic WHERE rollno = '$rollno'"; // Change this query according to your needs
        } else {
            // If roll number and name are not provided, select all records
            $sql = "SELECT * FROM student_basic";
        }

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Display table header
            echo "<table >";
            echo "<tr><th>Roll No</th><th>Name</th><th>Registration No</th><th>Email</th><th>Date of Birth</th><th>Blood Group</th><th>Address</th><th>Student Mobile</th><th>Aadhaar No</th><th>Mother Tongue</th><th>Mode of Transport</th><th>Higher Secondary Percentage</th><th>Father's Name</th><th>Father's Occupation</th><th>Father's Mobile</th><th>Mother's Name</th><th>Mother's Occupation</th><th>Mother's Mobile</th><th>Guardian's Name</th><th>Guardian Mobile No</th><th>Guardian's Occupation</th></tr>";
            // Output data of each row
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["rollno"]. "</td>";
                echo "<td>" . $row["name"]. "</td>";
                echo "<td>" . $row["regno"]. "</td>";
                echo "<td>" . $row["email"]. "</td>";
                echo "<td>" . $row["dob"]. "</td>";
                echo "<td>" . $row["bg"]. "</td>";
                echo "<td>" . $row["address"]. "</td>";
                echo "<td>" . $row["student_mobile"]. "</td>";
                echo "<td>" . $row["aadhaar_no"]. "</td>";
                echo "<td>" . $row["mt"]. "</td>";
                echo "<td>" . $row["mot"]. "</td>";
                echo "<td>" . $row["hsp"]. "</td>";
                echo "<td>" . $row["father_name"]. "</td>";
                echo "<td>" . $row["father_occupation"]. "</td>";
                echo "<td>" . $row["father_mobile"]. "</td>";
                echo "<td>" . $row["mother_name"]. "</td>";
                echo "<td>" . $row["mother_occupation"]. "</td>";
                echo "<td>" . $row["mother_mobile"]. "</td>";
                echo "<td>" . $row["gname"]. "</td>";
                echo "<td>" . $row["gmob"]. "</td>";
                echo "<td>" . $row["gocc"]. "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "0 results";
        }

        $conn->close();
        ?>
    </div>
</body>
</html>
