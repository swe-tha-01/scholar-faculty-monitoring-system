<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>home</title>
    <link rel="stylesheet" href="home.css">
    <style>
        /* Add CSS styling for centering label and dropdown */
        body {
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 10px;
        }

        select {
            width: 200px; /* Set the width of the dropdown */
            margin-bottom: 20px;
        }

        /* Style for making each option a hyperlink */
        #scholarDropdown option, #facultyDropdown option {
            display: block;
            padding: 5px;
            text-decoration: none;
            color: #333; /* Set text color */
        }

        /* Style for the "Previous" button */
        .button {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            background-color: #007BFF; /* Set the background color */
            color: #fff; /* Set text color */
            border: none;
            border-radius: 5px;
        }

        .button:hover {
            background-color: #0056b3; /* Change background color on hover */
        }
    </style>
    <script>
        
        // JavaScript function to redirect based on selected option
        function redirectToPage(selectElement) {
            var selectedValue = selectElement.value;

            // Redirect to the corresponding page based on the selected option
            switch (selectedValue) {
                case "3bcaa":
                    window.location.href = "3bcaa.php";
                    break;
                case "3bcab":
                    window.location.href = "3bcab.php";
                    break;
                case "2bcaa":
                    window.location.href = "2bcaa.php";
                    break;
                case "2bcab":
                    window.location.href = "2bcab.php";
                    break;
                case "1bcaa":
                    window.location.href = "1bcaa.php";
                    break;
                default:
                    // Handle other cases or provide a default action
                    break;
            }
        }

        // Function to handle faculty action selection
        function facultyAction(selectElement) {
            var selectedValue = selectElement.value;

            // Redirect or perform action based on the selected option
            switch (selectedValue) {
                case "add":
                    window.location.href = "add_faculty.php";
                    break;
                case "modify":
                    window.location.href = "modify_faculty.php";
                    break;
                case "search":
                    window.location.href = "search_faculty.php";
                    break;
                case "display":
                    window.location.href = "display_faculty.php";
                    break;
                case "delete":
                    window.location.href = "delete_faculty.php";
                    break;
                    
                default:
                    // Handle other cases or provide a default action
                    break;
            }
        }
        
    </script>
</head>
<body>
    <h2><mark>DEPARTMENT OF COMPUTER APPLICATION</mark></h2>
    <h2>SCHOLAR AND FACULTY MONITORING SYSTEM</h2>
    <img src="logo4.png" alt="logo3">
    <h3>Faculty Information</h3>
    
    <label for="facultyDropdown"></label>
    <select id="facultyDropdown" onchange="facultyAction(this)">
    <option value="" disabled selected>Faculty Actions</option>
        <option value="add">Add Faculty</option>
        <option value="modify">Modify Faculty</option>
        <option value="search">Search Faculty</option>
        <option value="display">Display Faculty</option>
        <option value="delete">Delete Faculty</option>
    </select>
    <img src="logo3.png" alt="logo4">
    <br>
    <h3>Scholar Information</h3>

     <!-- Centered label and dropdown with onchange attribute for scholars -->
     <label for="scholarDropdown"></label>
    <select id="scholarDropdown" onchange="redirectToPage(this)">
        <!-- Wrap each option with an anchor tag to make it a hyperlink -->
        <option value="" disabled selected>Select Scholar Program</option>
        <option value="3bcaa">3BCA-A</option>
        <option value="3bcab">3BCA-B</option>
        <option value="2bcaa">2BCA-A</option>
        <option value="2bcab">2BCA-B</option>
        <option value="1bcaa">1BCA-A</option>
    </select>
    <br>
   
    <br> <!-- Add a line break to separate the dropdown list from the previous content -->

    <a href="index.php" class="button arrow-button">Previous</a>
    
</body>
</html>
