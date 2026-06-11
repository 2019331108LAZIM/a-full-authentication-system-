<?php

declare(strict_types=1);

function output_username()
{
    if (isset($_SESSION["user_id"])) {
        
        echo 'You are logged in as ' . htmlspecialchars($_SESSION["user_username"]);
    } else {
        echo 'YOU ARE NOT LOGGED IN';
    }
}

function check_login_error()
{
    if (isset($_SESSION["errors_login"])) {
        $errors = $_SESSION["errors_login"];

        echo "<br>";

        foreach ($errors as $error) {
            
            echo '<p class="form-error">' . htmlspecialchars($error) . '</p>';
        }

        unset($_SESSION["errors_login"]);
    } elseif (isset($_GET["login"]) && $_GET["login"] === "success") {
        echo "<br>";
        echo '<p class="form-success">Login successful!</p>';
    }
}