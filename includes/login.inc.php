<?php

require_once 'config_session.inc.php';


if (isset($_SESSION["user_id"])) {
    header("Location: ../index.php");
    die();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST["username"]);
    $pwd = $_POST["pwd"];

    try {
        require_once 'dbh.inc.php';
        require_once 'login_model.inc.php';
        require_once 'login_contr.inc.php';

        $ip = $_SERVER['REMOTE_ADDR'];
        $limit_time_minutes = 15; 
        $max_attempts = 5;        

        $query = "SELECT COUNT(*) FROM login_attempts WHERE ip_address = :ip AND attempt_time > NOW() - INTERVAL :minutes MINUTE";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':ip', $ip);
        $stmt->bindParam(':minutes', $limit_time_minutes, PDO::PARAM_INT);
        $stmt->execute();
        $failed_attempts = $stmt->fetchColumn();

 
        if ($failed_attempts >= $max_attempts) {
            http_response_code(429);
            
            header("Retry-After: 900"); 
            
            $_SESSION["errors_login"] = ["rate_limit" => "Too many login attempts from this network. Please wait 15 minutes."];
            
            header("Location: ../index.php");
            die();
        }

        $error = [];

        if (is_input_empty($username, $pwd)) {
            $error["empty_input"] = "All fields are required.";
        }

        $result = get_user($pdo, $username);

        if (is_username_wrong($result)) {
            $error["wrong_username"] = "Wrong username or password.";
        }
        
        if (!is_username_wrong($result) && is_password_wrong($pwd, $result["pwd"])) {
            $error["wrong_password"] = "Wrong username or password.";
        }

        if ($error) {
            $log_query = "INSERT INTO login_attempts (ip_address) VALUES (:ip)";
            $log_stmt = $pdo->prepare($log_query);
            $log_stmt->bindParam(':ip', $ip);
            $log_stmt->execute();

            $_SESSION["errors_login"] = $error;
            header("Location: ../index.php");
            die();
        }


        $clear_query = "DELETE FROM login_attempts WHERE ip_address = :ip";
        $clear_stmt = $pdo->prepare($clear_query);
        $clear_stmt->bindParam(':ip', $ip);
        $clear_stmt->execute();

        $newSessionid = session_create_id();
        $sessionid = $newSessionid . "_" . $result["id"];
        session_id($sessionid);

        $_SESSION["user_id"] = $result["id"];
        $_SESSION["user_username"] = htmlspecialchars($result["username"]);
        $_SESSION['last_regeneration'] = time();

        header("Location: ../index.php?login=success");
        $stmt = null;
        $pdo = null;
        die();

    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }
} else {
    header("Location: ../index.php");
    die();
}