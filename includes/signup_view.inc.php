<?php

declare(strict_types=1);

function signup_inputs()
{
    // If username was previously entered and wasn't the cause of the error, keep it filled
    if (isset($_SESSION["signup_data"]["username"]) && !isset($_SESSION["errors_signup"]["username_taken"])) {
        echo '<input type="text" name="username" placeholder="Username" value="' . htmlspecialchars($_SESSION["signup_data"]["username"]) . '">';
    } else {
        echo '<input type="text" name="username" placeholder="Username">';
    }

    // Password fields are never kept filled for security reasons
    echo '<input type="password" name="pwd" placeholder="Password">';

    // If email was previously entered and valid, keep it filled
    if (isset($_SESSION["signup_data"]["email"]) && !isset($_SESSION["errors_signup"]["email_used"]) && !isset($_SESSION["errors_signup"]["invalid_email"])) {
        echo '<input type="text" name="email" placeholder="E-Mail" value="' . htmlspecialchars($_SESSION["signup_data"]["email"]) . '">';
    } else {
        echo '<input type="text" name="email" placeholder="E-Mail">';
    }
}

function check_signup_error()
{
    if (isset($_SESSION['errors_signup'])) {
        $errors = $_SESSION['errors_signup'];

        echo "<br>";

        foreach ($errors as $error) {
            echo '<p class="form-error">' . htmlspecialchars($error) . '</p>';
        }

        unset($_SESSION['errors_signup']);
    } elseif (isset($_GET["signup"]) && $_GET["signup"] === "success") {
        echo "<br>";
        echo '<p class="form-success">Signup successful!</p>';
    }
}