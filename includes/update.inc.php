<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    session_start();
    
    if (!isset($_SESSION["user_id"])) {
        header("Location: ../index.php");
        die();
    }

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $new_pwd = $_POST["new_pwd"];
    $current_pwd = $_POST["current_pwd"];

    try {
        require_once 'dbh.inc.php';
        require_once 'update_model.inc.php';
        require_once 'update_contr.inc.php';

        $errors = [];
        $user = get_user_by_id($pdo, $_SESSION["user_id"]);

        if (is_update_input_empty($username, $email, $current_pwd)) {
            $errors["empty_fields"] = "Fill in all mandatory profile inputs.";
        }
        if (is_email_invalid($email)) {
            $errors["invalid_email"] = "Please enter a valid email address.";
        }
        if (is_username_duplicate($pdo, $username, $_SESSION["user_id"])) {
            $errors["username_taken"] = "Username is already taken.";
        }
        if (is_email_duplicate($pdo, $email, $_SESSION["user_id"])) {
            $errors["email_taken"] = "Email is already registered.";
        }
        if (is_password_incorrect($current_pwd, $user["pwd"])) {
            $errors["wrong_password"] = "Verification failed. Current password incorrect.";
        }

        if ($errors) {
            $_SESSION["errors_update"] = $errors;
            header("Location: ../index.php?update=failed");
            die();
        }

        $hashed_password = null;
        if (!empty($new_pwd)) {
            $options = ['cost' => 12];
            $hashed_password = password_hash($new_pwd, PASSWORD_BCRYPT, $options);
        }

        update_user_profile($pdo, $_SESSION["user_id"], $username, $email, $hashed_password);
        
        $_SESSION["user_username"] = htmlspecialchars($username);

        header("Location: ../index.php?update=success");
        $pdo = null;
        die();

    } catch (PDOException $e) {
        die("Update routine failure: " . $e->getMessage());
    }
} else {
    header("Location: ../index.php");
    die();
}