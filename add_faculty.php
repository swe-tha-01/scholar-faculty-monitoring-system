<!DOCTYPE html>
<html>
<head>
    <title>Add Faculty</title>
    <style>
        body {
            background: linear-gradient(to right, #ccff66, #339933);
            text-align: center;
            color: white;
            font-family: Arial, sans-serif;
        }
        form {
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: left;
            padding: 20px;
            text-align: left;
            margin: 20px auto;
            max-width: 300px;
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
            color:black;
        }
        
        input[type="submit"] {
            background-color: blue;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        textarea {
            width: 100%;
            height: 100px;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            margin-bottom: 10px;
            resize: vertical;
        }
        input[type="submit"]:hover {
            background-color: darkblue;
        }
        a {
            color: black;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
            align-self: flex-start;
            margin-bottom: 20px;
        }
        .buttons-container {
            width: 100%;
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>
    <h2>Add Faculty</h2>
    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST") {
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
        $stmt = $conn->prepare("INSERT INTO faculties (image, faculty_id, name, dob, designation, email, phone_no, date_of_joined, academic_qualifications, courses_taught, research_interests, publications) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssssss", $image, $faculty_id, $name, $dob, $designation, $email, $phone_no, $date_of_joined, $academic_qualifications, $courses_taught, $research_interests, $publications);

        // Set parameters and execute
        $image = $_FILES["image"]["name"];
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

        $stmt->execute();
        echo "<span style='color:green;'><b>New Faculty Added SuccessFully</b></span>";

       
        $stmt->close();
        $conn->close();
    }
    ?>
    <form method="post" enctype="multipart/form-data">
        <label for="image">Image:</label>
        <input type="file" name="image" id="image" required><br>

        <label for="faculty_id">Faculty ID:</label>
        <input type="text" name="faculty_id" id="faculty_id" required><br>

        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required><br>

        <label for="dob">DOB:</label>
        <input type="date" name="dob" id="dob" required><br>

        <label for="designation">Designation:</label>
        <input type="text" name="designation" id="designation" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br>

        <label for="phone_no">Phone No:</label>
        <input type="text" name="phone_no" id="phone_no" required><br>

        <label for="date_of_joined">Date of Join:</label>
        <input type="date" name="date_of_joined" id="date_of_joined" required><br>

        <label for="academic_qualifications">Educational Qualifications:</label>
        <textarea name="academic_qualifications" id="academic_qualifications" rows="4" cols="50" required></textarea><br>

        <label for="courses_taught">Courses Taught:</label>
        <textarea name="courses_taught" id="courses_taught" rows="4" cols="50" required></textarea><br>

        <label for="research_interests">Research Interests:</label>
        <textarea name="research_interests" id="research_interests" rows="4" cols="50" required></textarea><br>

        <label for="publications">Publications:</label>
        <textarea name="publications" id="publications" rows="4" cols="50" required></textarea><br>

        <div class="buttons-container">
            <a href="home.php">Previous</a>
            <input type="submit" name="submit" value="Submit">
        </div>
    </form>
</body>
</html>
