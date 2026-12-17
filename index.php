<!DOCTYPE html>
<!--
Authors: Harshini Lakshman
Date: April 1st, 2026
Description: This is the HTML file for the login page of Cake Clicker. Users must enter their email and birthdate to either log in or create a new user..
-->
<html>

<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link rel="stylesheet" href="./css/cake.css">
    <meta name="viewport" content="width=device-width">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
        rel="stylesheet">
</head>

<body>

    <div class="popup" id="logInPopup">
        <div class="popupContent">
            <h2>Log In</h2>
            <form action="login.php" method="post" onsubmit="return validateEmail()">
                <label for="email">Email:</label><br>
                <input type="email" id="email" name="email" required placeholder="example@gmail.com"><br><br>

                <label for="birthdate">Birthdate:</label><br>
                <input type="date" id="birthdate" name="birthdate" required><br><br>

                <p id="error" style="color:red;"></p>

                <button type="submit">Submit</button>
            </form>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>

</html>