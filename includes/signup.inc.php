<?php

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST["username"];
    $pwd = $_POST["pwd"];
    $email = $_POST["email"];

    try{
        require_once 'dbh.inc.php';
        require_once 'signup_model.inc.php';
        require_once 'signup_contr.inc.php';

        $error= [];

        if(is_input_empty($username, $pwd, $email)){
            $error["empty_input"] = "All fields are required.";
        }
        if(is_email_invalid($email)){
            $error["invalid_email"] = "Invalid email format.";
        }
        if(is_username_taken($pdo, $username)){
            $error["username_taken"] = "Username is already taken.";
        }
        if(is_email_registered($pdo, $email)){
            $error["email_registered"] = "Email is already registered.";
        }

        require_once 'config_session.inc.php';

        if($error){
            $_SESSION["error_signup"] = $error;

                $signupdata = [
                'username' => $username,
                'email' => $email
];
            $_SESSION["signup_data"] = $signupdata;
            header("Location: ../index.php");
            die();
        }
        

        create_user($pdo, $username, $pwd, $email);
        
        header("Location: ../index.php?signup=success");
        $stmt = null;
        $pdo = null;
        die();
       
    }
    catch(PDOException $e){
        die("Query failed: " . $e->getMessage());
    }

} else{
    header("Location: index.php");
    die();
}