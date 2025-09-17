<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <div id="header">
        <img  src="logo2.jpeg" alt="Second Logo" style="position:absolute;top:20px;left:50px;width:130px;height:120px">
        <img src="logo_1.jpeg" alt="Logo" style="position:absolute;top:20px;right:50px;width:120px;height:120px">
        <h2><pre>     DHARMAMURTHI RAO BAHADUR CALAVALA CUNNAN CHETTY'S HINDU COLLEGE(SHIFT-2)</pre></h4>
        <p><h5>"LINGUISTIC (TELUGU) MINORITY STATUS"<br> CONFERRED BY THE GOVERMENT OF TAMILNADU <br>Re-accredited by NAAC-institution affiliated to the University of Madras<br> Dharmamurthi Nagar, Pattabiram, Chennai-72.<br>Phone:044-26850887|7397387413</h5></p>
    </div>
    <br>
    <br>

    <h2><b>DEPARTMENT OF COMPUTER APPLICATION</h2></b>


    <div id="login-container">
        <form action="login.php" method="post">
        <h2 style="text-align:center;">LOGIN</h2>
        <?php
         if(isset($_GET['error']))
        { ?> 
           <p class="error"> <?php echo $_GET['error']; ?></p> <?php
        }?>
            <label>Username</label>
            <input type="text" name="uname"  placeholder="User Name">

            <label >Password</label>
            <input type="password"  name="password" placeholder="Password">

            <input type="submit" value="Login">
    </form>
</div>
</body>
</html>