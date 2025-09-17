<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project3";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to fetch all information based on roll number and name
function getStudentInfo($rollno, $name, $conn) {
    $sql = "SELECT * FROM student_basic WHERE rollno='$rollno' AND name='$name'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
       
        while($row = $result->fetch_assoc()) {
            
                echo "<div style='text-align: left; margin: 20px; border: 3px solid black; padding: 20px;'>";
                echo '<div style="margin: 10px; border: 2px solid black;  display: inline-block;">';

                echo "<img src='data:image/png;base64,".base64_encode($row['image'])."' style='max-width: 200px;' />";
                  echo"</div>";
                
            echo "<p><b>Roll No:</b> " . $row['rollno'] . "</p>";
            echo "<p><b>Name: </b>" . $row['name'] . "</p>";
            echo "<p><b>Registration No: </b>" . $row['regno'] . "</p>";
            echo "<p><b>Email: </b>" . $row['email'] . "</p>";
            echo "<p><b>Date of Birth: </b>" . $row['dob'] . "</p>";
            echo "<p><b>Blood Group: </b>" . $row['bg'] . "</p>";
            echo "<p><b>Address: </b>" . $row['address'] . "</p>";
            echo "<p><b>Student Mobile: </b>" . $row['student_mobile'] . "</p>";
            echo "<p><b>Aadhaar No:</b> " . $row['aadhaar_no'] . "</p>";
            echo "<p><b>Mother Tongue: </b>" . $row['mt'] . "</p>";
            echo "<p><b>Mode of Transport: </b>" . $row['mot'] . "</p>";
            echo "<p><b>Higher Secondary Percentage: </b>" . $row['hsp'] . "</p>";
            echo "<p><b>Father's Name:</b> " . $row['father_name'] . "</p>";
            echo "<p><b>Father's Occupation:</b> " . $row['father_occupation'] . "</p>";
            echo "<p><b>Father's Mobile:</b> " . $row['father_mobile'] . "</p>";
            echo "<p><b>Mother's Name: </b>" . $row['mother_name'] . "</p>";
            echo "<p><b>Mother's Occupation: </b>" . $row['mother_occupation'] . "</p>";
            echo "<p><b>Mother's Mobile: </b>" . $row['mother_mobile'] . "</p>";
            echo "<p><b>Guardian's Name: </b>" . $row['gname'] . "</p>";
            echo "<p><b>Guardian Mobile No: </b>" . $row['gmob'] . "</p>";
            echo "<p><b>Guardian's Occupation: </b>" . $row['gocc'] . "</p>";


            function displayAttendance($conn, $rollno) {
                $sql_attendance = "SELECT * FROM attendance WHERE rollno='$rollno'";
                $result_attendance = $conn->query($sql_attendance);
                if ($result_attendance->num_rows > 0) {
            
                    echo "<table border='2' style='text-align: center;'>";

                    echo "<tr><th>Semester</th><th>Working Days</th><th>Days Present</th><th>Days Absent</th></tr>";
                    
                    while($row_attendance = $result_attendance->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>".$row_attendance['semester']."</td>";
                        echo "<td>".$row_attendance['working_days']."</td>";
                        echo "<td>".$row_attendance['days_present']."</td>";
                        echo "<td>".$row_attendance['days_absent']."</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo "No attendance records found for $semester";
                }
            }
            
            echo "<h2>Attendance Record</h2>";
            displayAttendance($conn, $row['rollno'], 'attendance');

            // Fetch semester1 information
            echo "<h2>Semester1</h2>";
            displaySemesterInfo($conn, $row['rollno'], 'semester1');

            // Fetch semester2 information
            echo "<h2>Semester2</h2>";
            displaySemesterInfo($conn, $row['rollno'], 'semester2');

            // Fetch semester3 information
            echo "<h2>Semester3</h2>";
            displaySemesterInfo($conn, $row['rollno'], 'semester3');

            echo "<h2>Semester4</h2>";
            displaySemesterInfo($conn, $row['rollno'], 'semester4');

            
            echo "<h2>Semester5</h2>";
            displaySemesterInfo($conn, $row['rollno'], 'semester5');

            
            echo "<h2>Semester6</h2>";
            displaySemesterInfo($conn, $row['rollno'], 'semester6');




           
        }
        
    } else {
        echo "No results found";
    }
}

function displaySemesterInfo($conn, $rollno, $semester) {
    $sql_semester = "SELECT * FROM $semester WHERE rollno='$rollno'";
    $result_semester = $conn->query($sql_semester);
    if ($result_semester->num_rows > 0) {
        // Print table header
        echo "<table border='2'>";
        echo "<tr><th>subcode</th><th>subject</th><th>marks</th></tr>";
        
        // Print table data
        while($row_semester = $result_semester->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row_semester['subcode']."</td>";
            echo "<td>".$row_semester['subject']."</td>";
            echo "<td style='text-align: center;'>".$row_semester['marks']."</td>";
            echo "</tr>";
        }
        echo "</table>"; // Close the table
    } else {
        echo "No $semester results found";
    }
}
echo "<br><a href='2bcaa.php' style='text-decoration: none;'>";
    echo "<button style='background-color: #007BFF; color: #fff; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;'>";
    echo "Previous";
    echo "</button></a>";
    echo "</div>";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['rollno']) && isset($_POST['name'])) {
    $rollno = $_POST['rollno'];
    $name = $_POST['name'];
    getStudentInfo($rollno, $name, $conn);
}
?>
