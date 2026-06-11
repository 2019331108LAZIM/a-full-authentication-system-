<?php

declare(strict_types=1);

function check_update_messages() {
    if (isset($_SESSION["errors_update"])) {
        $errors = $_SESSION["errors_update"];
        foreach ($errors as $error) {
            echo '<p class="form-error">' . htmlspecialchars($error) . '</p>';
        }
        unset($_SESSION["errors_update"]);
    } elseif (isset($_GET["update"]) && $_GET["update"] === "success") {
        echo '<p class="form-success">Profile updated successfully!</p>';
    }
}