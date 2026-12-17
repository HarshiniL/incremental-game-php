<?php
/*
 * Author: Harshini Lakshman
 * Date: April 1st 2026
 * Description: This is the PHP file for user login and registration for Cake Clicker. 
 * It recieves email and birthdate using POST and starts a session.
 */
session_start();
require("connect.php");

// login inputs
$email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
$birthdate = filter_input(INPUT_POST, "birthdate");

// check for missing input
if (!$email || !$birthdate) {
    echo "<p>Error: Missing Input.</p>";
    echo "<a href='index.php'><button>Go back</button></a>";
    exit();
}

// check if user exists
$stmt = $dbh->prepare("SELECT * FROM players WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login Result</title>
    <link rel="stylesheet" href="./css/cake.css">
    <meta name="viewport" content="width=device-width">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
        rel="stylesheet">
</head>

<body>
    <div id="container">
        <div id="logInPopup">
            <div class="popupContent">
                <?php
                $successLogin = false;
                if ($user) {
                    if ($user["birthdate"] === $birthdate) {
                        // birthdate correct
                        $successLogin = true;
                        $_SESSION["email"] = $email;
                        echo "<h2>Welcome back!</h2>";
                        echo "<p>You have logged in before.</p>";
                    } else {
                        // birthdate incorrect
                        echo "<h2>Error</h2>";
                        echo "<p>Incorrect birthdate. The email you chose is taken. Please try again.</p>";
                        echo "<a href='index.php'><button>Go back</button></a>";
                        exit();
                    }
                } else {
                    // user doesn't exists, create new
                    $successLogin = true;
                    $stmt = $dbh->prepare("INSERT INTO players (email, birthdate) VALUES (?, ?)");
                    $success = $stmt->execute([$email, $birthdate]);

                    if (!$success) {
                        die("Database insert error.");
                    }
                    $_SESSION["email"] = $email;

                    echo "<h2>Welcome!</h2>";
                    echo "<p>New user registered</p>";
                }
                ?>

                <?php if ($successLogin): ?>
                    <a href="play.php">
                        <button>Play Cake Clicker!</button>
                    </a>
                <?php endif; ?>
                <a href="index.php">
                    <button type="button">Go back</button>
                </a>
            </div>
        </div>
    </div>
</body>

</html>