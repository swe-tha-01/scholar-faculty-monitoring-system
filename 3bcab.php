<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information Search</title>
    <link rel="stylesheet" href="2style.css">
</head>
<body>
    <div class="container">
        <h2>Student Information Search</h2>
        <form action="search3bcab.php" method="POST">
            <label for="rollno">Roll No:</label>
            <input type="text" id="rollno" name="rollno" required>
            <br><br>
            <label for="name">Student Name:</label>
            <input type="text" id="name" name="name" required>
            <br><br>
            <button class="previous-button" type="button" onclick="window.location.href = 'home.php';">Previous</button>
             <br>
            <button class="search-button" type="submit">Search</button>
             
            <!-- Add buttons for Add, Update, and Delete -->
            <button class="add-button" type="button" onclick="window.location.href = 'addbca3b.php';">Add</button>
            <button class="display-button" type="button" onclick="window.location.href = 'displaybca3b.php';">Display</button>
            <button class="delete-button" type="button" onclick="window.location.href = 'deletebca3b.php';">Delete</button>
        </form>
    </div>
</body>
</html>
