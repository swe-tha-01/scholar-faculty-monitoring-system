<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Faculty</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
       <button class="previous-button" onclick="window.location.href = 'home.php';">Previous</button>
       <h2 style="text-align:center;">Faculty Informations</h2>
   
          
           
       
    <table>
        <tr>
          
            <th>Faculty ID</th>
            <th>Name</th>
            <th>Date of Birth</th>
            <th>Designation</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Date of Joined</th>
            <th>Academic Qualifications</th>
            <th>Courses Taught</th>
            <th>Research Interests</th>
            <th>Publications</th>
        </tr>
        <?php
        // Database connection
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "faculty_management";

        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Fetch data from the database
        $sql = "SELECT * FROM faculties";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Output data of each row
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                
                echo "<td>" . $row["faculty_id"] . "</td>";
                echo "<td>" . $row["name"] . "</td>";
                echo "<td>" . $row["dob"] . "</td>";
                echo "<td>" . $row["designation"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td>" . $row["phone_no"] . "</td>";
                echo "<td>" . $row["date_of_joined"] . "</td>";
                echo "<td>" . $row["academic_qualifications"] . "</td>";
                echo "<td>" . $row["courses_taught"] . "</td>";
                echo "<td>" . $row["research_interests"] . "</td>";
                echo "<td>" . $row["publications"] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "0 results";
        }
        $conn->close();
        ?>
    </table>
</body>
</html>
