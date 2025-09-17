<!DOCTYPE html>
<html>
<head>
    <title>Search Faculty</title>
   
</head>
<body>
<h2 style="text-align:center;">Search Faculty</h2>
    <form method="post" style="text-align:center;">
        Name: <input type="text" name="faculty_name" required>
        <input type="submit" name="search" value="Search" style="background-color: #007BFF; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;">
    </form>
    <form action="home.php" style="text-align:left;">
        <input type="submit" value="Previous" style="background-color: #007BFF; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
        // Database connection
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "faculty_management";

        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Get search query
        $faculty_name = $_POST['faculty_name'];

        // Prepare and execute SQL query
        $sql = "SELECT * FROM faculties WHERE name LIKE '%$faculty_name%'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div style='text-align: left; margin: 20px; border: 3px solid black; padding: 20px;'>";
                echo '<div style="margin: 10px; border: 2px solid black;  display: inline-block;">';
                echo '<img src="' . $row["image"] . '" alt="Staff Image" style="max-width: 300px; max-height: 290px;">';
                echo '</div><br>';
                  echo "<b>Faculty ID:</b> " . $row["faculty_id"] . "<br>";
                echo "<br>";
                echo "<b>Name: </b>" . $row["name"] . "<br>";
                echo "<br>";
                echo "<b>DOB: </b>" . $row["dob"] . "<br>";
                echo "<br>";
                echo "<b>Designation: </b>" . $row["designation"] . "<br>";
                echo "<br>";
                echo "<b>Email:</b> " . $row["email"] . "<br>";
                echo "<br>";
                echo "<b>Phone No: </b>" . $row["phone_no"] . "<br>";
                echo "<br>";
                echo "<b>Date of Join: </b>" . $row["date_of_joined"] . "<br>";
                echo "<br>";
                echo "<b>Academic Qualifications: </b>" . $row["academic_qualifications"] . "<br>";
                echo "<br>";
                echo "<b>Courses Taught: </b>" . $row["courses_taught"] . "<br>";
                echo "<br>";
                echo "<b>Research Interest: </b>" . $row["research_interests"] . "<br>";
                echo "<br>";
                echo "<b>Publications: </b>" . $row["publications"] . "<br>";
                echo "</div>";
            }
        } 
        else {
            echo "No results found";
        }

        $conn->close();
    }
    ?>

</body>
</html>
