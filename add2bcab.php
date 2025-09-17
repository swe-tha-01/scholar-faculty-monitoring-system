<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student Details</title>
    <style>
        body{
            background:linear-gradient(to right,#ccff66,#339933);
        }
        h2{
            text-align:center;
            color:white;
        }
        /* Define blue color for the previous button */
        .previous-button {
            background-color: blue;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        label {
            display: inline-block;
            width: 150px; /* Adjust width as needed */
            text-align: right;
            margin-right: 10px;
        }
        
        /* Style for input fields */
        input[type="text"],
        input[type="date"],
        input[type="file"] {
            width: 300px; /* Adjust width as needed */
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        /* Style for submit button */
        input[type="submit"] {
            background-color: blue;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
    </style>
   

</head>
<body>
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST['submit_student'])) {
        if(isset($_FILES['image']) && !empty($_FILES['image']['tmp_name'])) {
            $image = $_FILES['image']['tmp_name']; // Temporary location of the uploaded file
            $imgContent = addslashes(file_get_contents($image)); // Convert image to binary data
        } else {
            // handle image not uploaded
            $imgContent = null;
        }
        
        // Prepare SQL statement to insert data into student_basic table

        // Code for adding student details
        // Collect form data
        $rollno = $_POST["rollno"];
        $name = $_POST["name"];
        $regno = $_POST["regno"];
        $email = $_POST["email"];
        $dob = $_POST["dob"];
        $bg=$_POST["bg"];
        $address = $_POST["address"];
        $student_mobile= isset($_POST["student_mobile"]) ? $_POST["student_mobile"] : "";
        $aadhaar_no = $_POST["aadhaar_no"];
        $mt=$_POST["mt"];
        $mot=$_POST["mot"];
        $hsp=$_POST["hsp"];
        
        $father_name = $_POST["father_name"];
        $father_occupation = $_POST["father_occupation"];
        $father_mobile = isset($_POST["father_mobile"]) ? $_POST["father_mobile"] : "";
        $mother_name = $_POST["mother_name"];
        $mother_occupation = $_POST["mother_occupation"];
        $mother_mobile = isset($_POST["mother_mobile"]) ? $_POST["mother_mobile"] : "";

        // Prepare SQL statement to check if rollno already exists
        $check_sql = "SELECT * FROM student_basic WHERE rollno = '$rollno'";
        $result = $conn->query($check_sql);

        // Check if rollno already exists
        if ($result->num_rows > 0) {
            echo "Error: Rollno already exists in the database";
        } else {
            // Prepare SQL statement to insert data into student_basic table
            $sql = "INSERT INTO student_basic (image,rollno, name, regno, email, dob, bg, address, student_mobile, aadhaar_no, mt,mot,hsp ,father_name, father_occupation, father_mobile, mother_name, mother_occupation, mother_mobile)
                    VALUES ('$imgContent','$rollno', '$name', '$regno', '$email', '$dob','$bg','$address', '$student_mobile', '$aadhaar_no','$mt','$mot','$hsp', '$father_name', '$father_occupation', '$father_mobile', '$mother_name', '$mother_occupation', '$mother_mobile')";

            // Execute SQL statement
            if ($conn->query($sql) === TRUE) {
                echo "New record created successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }

     elseif(isset($_POST['submit_attendance'])) {
        // Code for adding attendance details
        // Validate form data
        if(empty($_POST["rollno"]) || empty($_POST["semester"]) || empty($_POST["working_days"]) || empty($_POST["days_present"]) || empty($_POST["days_absent"])) {
            echo "All fields are required";
        } else {
            // Collect form data
            $rollno = $_POST["rollno"];
            $semester = $_POST["semester"];
            $working_days = $_POST["working_days"];
            $days_present = $_POST["days_present"];
            $days_absent = $_POST["days_absent"];

            // Prepare SQL statement to insert data into attendance table
            $sql = "INSERT INTO attendance (rollno, semester, working_days, days_present, days_absent)
                    VALUES ('$rollno', '$semester', '$working_days', '$days_present', '$days_absent')";

            // Execute SQL statement
            if ($conn->query($sql) === TRUE) {
                echo "Attendance record added successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    } elseif(isset($_POST['submit_marks_semester1'])) {
        // Code for adding semester marks details
        // Validate form data
        if(empty($_POST["rollno"]) || empty($_POST["subcode"]) || empty($_POST["subject"]) || empty($_POST["marks"])) {
            echo "All fields are required";
        } else {
            // Collect form data
            $rollno = $_POST["rollno"];
            $subcode = $_POST["subcode"];
            $subject = $_POST["subject"];
            $marks = $_POST["marks"];

            // Prepare SQL statement to insert data into semester1 table
            $sql = "INSERT INTO semester1 (rollno, subcode, subject, marks)
                    VALUES ('$rollno', '$subcode', '$subject', '$marks')";

            // Execute SQL statement
            if ($conn->query($sql) === TRUE) {
                echo "Semester marks added successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    } elseif(isset($_POST['submit_marks_semester2'])) {
        // Code for adding semester marks details
        // Validate form data
        if(empty($_POST["rollno"]) || empty($_POST["subcode"]) || empty($_POST["subject"]) || empty($_POST["marks"])) {
            echo "All fields are required";
        } else {
            // Collect form data
            $rollno = $_POST["rollno"];
            $subcode = $_POST["subcode"];
            $subject = $_POST["subject"];
            $marks = $_POST["marks"];

            // Prepare SQL statement to insert data into semester2 table
            $sql = "INSERT INTO semester2 (rollno, subcode, subject, marks)
                    VALUES ('$rollno', '$subcode', '$subject', '$marks')";

            // Execute SQL statement
            if ($conn->query($sql) === TRUE) {
                echo "Semester marks added successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    } elseif(isset($_POST['submit_marks_semester3'])) {
        // Code for adding semester marks details
        // Validate form data
        if(empty($_POST["rollno"]) || empty($_POST["subcode"]) || empty($_POST["subject"]) || empty($_POST["marks"])) {
            echo "All fields are required";
        } else {
            // Collect form data
            $rollno = $_POST["rollno"];
            $subcode = $_POST["subcode"];
            $subject = $_POST["subject"];
            $marks = $_POST["marks"];

            // Prepare SQL statement to insert data into semester3 table
            $sql = "INSERT INTO semester3 (rollno, subcode, subject, marks)
                    VALUES ('$rollno', '$subcode', '$subject', '$marks')";

            // Execute SQL statement
            if ($conn->query($sql) === TRUE) {
                echo "Semester marks added successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }
    elseif(isset($_POST['submit_marks_semester4'])) {
        // Code for adding semester marks details
        // Validate form data
        if(empty($_POST["rollno"]) || empty($_POST["subcode"]) || empty($_POST["subject"]) || empty($_POST["marks"])) {
            echo "All fields are required";
        } else {
            // Collect form data
            $rollno = $_POST["rollno"];
            $subcode = $_POST["subcode"];
            $subject = $_POST["subject"];
            $marks = $_POST["marks"];

            // Prepare SQL statement to insert data into semester3 table
            $sql = "INSERT INTO semester4 (rollno, subcode, subject, marks)
                    VALUES ('$rollno', '$subcode', '$subject', '$marks')";

            // Execute SQL statement
            if ($conn->query($sql) === TRUE) {
                echo "Semester marks added successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }

    elseif(isset($_POST['submit_marks_semester5'])) {
        // Code for adding semester marks details
        // Validate form data
        if(empty($_POST["rollno"]) || empty($_POST["subcode"]) || empty($_POST["subject"]) || empty($_POST["marks"])) {
            echo "All fields are required";
        } else {
            // Collect form data
            $rollno = $_POST["rollno"];
            $subcode = $_POST["subcode"];
            $subject = $_POST["subject"];
            $marks = $_POST["marks"];

            // Prepare SQL statement to insert data into semester3 table
            $sql = "INSERT INTO semester5 (rollno, subcode, subject, marks)
                    VALUES ('$rollno', '$subcode', '$subject', '$marks')";

            // Execute SQL statement
            if ($conn->query($sql) === TRUE) {
                echo "Semester marks added successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }

    elseif(isset($_POST['submit_marks_semester6'])) {
        // Code for adding semester marks details
        // Validate form data
        if(empty($_POST["rollno"]) || empty($_POST["subcode"]) || empty($_POST["subject"]) || empty($_POST["marks"])) {
            echo "All fields are required";
        } else {
            // Collect form data
            $rollno = $_POST["rollno"];
            $subcode = $_POST["subcode"];
            $subject = $_POST["subject"];
            $marks = $_POST["marks"];

            // Prepare SQL statement to insert data into semester3 table
            $sql = "INSERT INTO semester6 (rollno, subcode, subject, marks)
                    VALUES ('$rollno', '$subcode', '$subject', '$marks')";

            // Execute SQL statement
            if ($conn->query($sql) === TRUE) {
                echo "Semester marks added successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }


}
?>
    <a href="2bcab.php" class="previous-button">Previous</a>
    <h2>ADD STUDENT</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
        <!-- Student details form -->
        
        <label for="image"><b>Profile Image:</b></label>
        <input type="file" name="image" id="image"><br><br>

        <label for="rollno"><b>Roll No:</b></label>
        <input type="text" name="rollno" id="rollno"><br><br>
       <label for="name"><b>Name:</b></label>
        <input type="text" name="name" id="name"><br><br>
        
        <label for="regno"><b>Registration No:</b></label>
        <input type="text" name="regno" id="regno"><br><br>
        
        <label for="email"><b>Email:</b></label>
        <input type="text" name="email" id="email"><br><br>
        
        <label for="dob"><b>Date of Birth:</b></label>
        <input type="date" name="dob" id="dob"><br><br>
        
        <label for="bg"><b>Blood Group:</b></label>
        <input type="text" name="bg" id="bg"><br><br>
        
        <label for="address"><b>Address:</b></label>
        <input type="text" name="address" id="address"><br><br>
        
        <label for="student_mobile"><b>Student Mobile No:</b></label>
        <input type="text" name="student_mobile" id="student_mobile"><br><br>
        
        <label for="aadhaar_no"><b>Aadhaar No:</b></label>
        <input type="text" name="aadhaar_no" id="aadhaar_no"><br><br>
        
        <label for="mt"><b>Mother tongue:</b></label>
        <input type="text" name="mt" id="mt"><br><br>
        
        <label for="mot"><b>Mode of transport:</b></label>
        <input type="text" name="mot" id="mot"><br><br>
        
        <label for="hsp"><b>Higher secondary percentage:</b></label>
        <input type="text" name="hsp" id="hsp"><br><br>
        
        
        
        <label for="father_name"><b>Father's Name:</b></label>
        <input type="text" name="father_name" id="father_name"><br><br>
        
        <label for="father_occupation"><b>Father's Occupation:</b></label>
        <input type="text" name="father_occupation" id="father_occupation"><br><br>
        
        <label for="father_mobile"><b>Father's Mobile No:</b></label>
        <input type="text" name="father_mobile" id="father_mobile"><br><br>
        
        <label for="mother_name"><b>Mother's Name:</b></label>
        <input type="text" name="mother_name" id="mother_name"><br><br>
        
        <label for="mother_occupation"><b>Mother's Occupation:</b></label>
        <input type="text" name="mother_occupation" id="mother_occupation"><br><br>
        
        <label for="mother_mobile"><b>Mother's Mobile No:</b></label>
        <input type="text" name="mother_mobile" id="mother_mobile"><br><br>
        
       
        
        <!-- Rest of the student details fields -->
        <!-- ... -->
        
        <input type="submit" name="submit_student" value="Add Student">
    </form>

    <hr>

    <h2>ADD ATTENDANCE</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <!-- Attendance form -->
        <label for="rollno"><b>Roll No:</b></label>
        <input type="text" name="rollno" id="rollno" required><br><br>

        <label for="semester"><b>Semester:</b></label>
        <input type="text" name="semester" id="semester" required><br><br>

        <label for="working_days"><b>Working Days:</b></label>
        <input type="text" name="working_days" id="working_days" required><br><br>

        <label for="days_present"><b>Days Present:</b></label>
        <input type="text" name="days_present" id="days_present" required><br><br>

        <label for="days_absent"><b>Days Absent:</b></label>
        <input type="text" name="days_absent" id="days_absent" required><br><br>


        <!-- Rest of the attendance fields -->
        <!-- ... -->
        
        <input type="submit" name="submit_attendance" value="Add Attendance">
    </form>

    <hr>

    <h2>SEMESTER1</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <!-- Semester marks form -->
        <label for="rollno"><b>Roll No:</b></label>
        <input type="text" name="rollno" id="rollno" required><br><br>
        <label for="subcode"><b>Subject Code:</b></label>
        <input type="text" name="subcode" id="subcode" required><br><br>

        <label for="subject"><b>Subject:</b></label>
        <input type="text" name="subject" id="subject" required><br><br>

        <label for="marks"><b>Marks:</b></label>
        <input type="text" name="marks" id="marks" required><br><br>

        <input type="submit" name="submit_marks_semester1" value="Add Semester1 Marks">
    </form>
    <hr>
    <h2>SEMESTER2</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <!-- Semester marks form -->
        <label for="rollno"><b>Roll No:</b></label>
        <input type="text" name="rollno" id="rollno" required><br><br>
        <label for="subcode"><b>Subject Code:</b></label>
        <input type="text" name="subcode" id="subcode" required><br><br>

        <label for="subject"><b>Subject:</b></label>
        <input type="text" name="subject" id="subject" required><br><br>

        <label for="marks"><b>Marks:</b></label>
        <input type="text" name="marks" id="marks" required><br><br>

        <input type="submit" name="submit_marks_semester2" value="Add Semester2 Marks">
    </form>
    <hr>
    <h2>SEMESTER3</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <!-- Semester marks form -->
        <label for="rollno"><b>Roll No:</b></label>
        <input type="text" name="rollno" id="rollno" required><br><br>
        <label for="subcode"><b>Subject Code:</b></label>
        <input type="text" name="subcode" id="subcode" required><br><br>

        <label for="subject"><b>Subject:</b></label>
        <input type="text" name="subject" id="subject" required><br><br>

        <label for="marks"><b>Marks:</b></label>
        <input type="text" name="marks" id="marks" required><br><br>

        <input type="submit" name="submit_marks_semester3" value="Add Semester3 Marks">
    </form>

    <hr>
    <h2>SEMESTER4</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <!-- Semester marks form -->
        <label for="rollno"><b>Roll No:</b></label>
        <input type="text" name="rollno" id="rollno" required><br><br>
        <label for="subcode"><b>Subject Code:</b></label>
        <input type="text" name="subcode" id="subcode" required><br><br>

        <label for="subject"><b>Subject:</b></label>
        <input type="text" name="subject" id="subject" required><br><br>

        <label for="marks"><b>Marks:</b></label>
        <input type="text" name="marks" id="marks" required><br><br>

        <input type="submit" name="submit_marks_semester4" value="Add Semester4 Marks">
    </form>

    <hr>
    <h2>SEMESTER5</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <!-- Semester marks form -->
        <label for="rollno"><b>Roll No:</b></label>
        <input type="text" name="rollno" id="rollno" required><br><br>
        <label for="subcode"><b>Subject Code:</b></label>
        <input type="text" name="subcode" id="subcode" required><br><br>

        <label for="subject"><b>Subject:</b></label>
        <input type="text" name="subject" id="subject" required><br><br>

        <label for="marks"><b>Marks:</b></label>
        <input type="text" name="marks" id="marks" required><br><br>

        <input type="submit" name="submit_marks_semester5" value="Add Semester5 Marks">
    </form>
    <hr>
    <h2>SEMESTER6</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <!-- Semester marks form -->
        <label for="rollno"><b>Roll No:</b></label>
        <input type="text" name="rollno" id="rollno" required><br><br>
        <label for="subcode"><b>Subject Code:</b></label>
        <input type="text" name="subcode" id="subcode" required><br><br>

        <label for="subject"><b>Subject:</b></label>
        <input type="text" name="subject" id="subject" required><br><br>

        <label for="marks"><b>Marks:</b></label>
        <input type="text" name="marks" id="marks" required><br><br>

        <input type="submit" name="submit_marks_semester6" value="Add Semester6 Marks">
    </form>
  
  
</body>
</html>
