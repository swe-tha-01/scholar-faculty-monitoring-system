<!DOCTYPE html>
<html>
<head>
    <title>Modify Faculty</title>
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
            display: inline-block;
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
        input[type="submit"] {
            background-color: blue;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: darkblue;
        }
        a {
            color: black;
            text-decoration: none;
            margin-top: 10px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <h2>Modify Faculty</h2>
    <form method="post" enctype="multipart/form-data">
        Name: <input type="text" name="faculty_name" required>
        <input type="submit" name="search" value="Search">
        <a href="home.php">Previous</a>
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
        $sql = "SELECT * FROM faculties WHERE name = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $faculty_name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Display form for modifying faculty information
            $row = $result->fetch_assoc();
    ?>
            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data">
                Image: <input type="file" name="image" required><br>
                Faculty ID: <input type="text" name="faculty_id" value="<?php echo $row['faculty_id']; ?>" required><br>
                Name: <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br>
                DOB: <input type="date" name="dob" value="<?php echo $row['dob']; ?>" required><br>
                Designation: <input type="text" name="designation" value="<?php echo $row['designation']; ?>" required><br>
                Email: <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br>
                Phone No: <input type="text" name="phone_no" value="<?php echo $row['phone_no']; ?>" required><br>
                Date of Join: <input type="date" name="date_of_joined" value="<?php echo $row['date_of_joined']; ?>" required><br>
                Educational Qualifications: <input type="text" name="academic_qualifications" value="<?php echo $row['academic_qualifications']; ?>" required><br>
                Courses Taught: <input type="text" name="courses_taught" value="<?php echo $row['courses_taught']; ?>" required><br>
                Research Interests: <input type="text" name="research_interests" value="<?php echo $row['research_interests']; ?>" required><br>
                Publications: <input type="text" name="publications" value="<?php echo $row['publications']; ?>" required><br>
                <input type="submit" name="submit" value="Update">
            </form>
    <?php
        } else {
            echo "<p style='color: red;'><b>Faculty not found</b></p>";
                }

        $stmt->close();
        $conn->close();
    }
    ?>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
        // Database connection
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "faculty_management";

        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepare and bind parameters
        $stmt = $conn->prepare("UPDATE faculties SET name=?, dob=?, designation=?, email=?, phone_no=?, date_of_joined=?, academic_qualifications=?, courses_taught=?, research_interests=?, publications=?, image=? WHERE faculty_id=?");
        $stmt->bind_param("ssssssssssss", $name, $dob, $designation, $email, $phone_no, $date_of_joined, $academic_qualifications, $courses_taught, $research_interests, $publications, $image, $faculty_id);

        // Set parameters
        $faculty_id = $_POST['faculty_id'];
        $name = $_POST['name'];
        $dob = $_POST['dob'];
        $designation = $_POST['designation'];
        $email = $_POST['email'];
        $phone_no = $_POST['phone_no'];
        $date_of_joined = $_POST['date_of_joined'];
        $academic_qualifications = $_POST['academic_qualifications'];
        $courses_taught = $_POST['courses_taught'];
        $research_interests = $_POST['research_interests'];
        $publications = $_POST['publications'];
        
        // File upload
        $image = $_FILES['image']['name'];
        $temp_name = $_FILES['image']['tmp_name'];
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        move_uploaded_file($temp_name, $target_dir . $image);

        // Execute update query
        if ($stmt->execute()) {
            echo "<h3 style='color:green;'><b>Faculty information updated successfully</b></h3>";
        } else {
            echo "<p>Error updating faculty information: " . $conn->error . "</p>";
        }

        $stmt->close();
        $conn->close();
    }
    ?>
</body>
</html>
