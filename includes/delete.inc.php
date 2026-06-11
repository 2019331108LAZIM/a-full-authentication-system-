 <?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    session_start();

    if (!isset($_SESSION["user_id"])) {
        header("Location: ../index.php");
        die();
    }

    $current_pwd = $_POST["current_pwd"];

    try {
        require_once 'dbh.inc.php';
        require_once 'update_model.inc.php'; 

        $user = get_user_by_id($pdo, $_SESSION["user_id"]);

        if (!password_verify($current_pwd, $user["pwd"])) {
            
            $_SESSION["errors_update"] = ["delete_fail" => "Could not delete account: Incorrect password confirmation."];
            header("Location: ../index.php?delete=failed");
            die();
        }

        
        $query = "DELETE FROM users WHERE id = :id;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":id", $_SESSION["user_id"], PDO::PARAM_INT);
        $stmt->execute();

        session_unset();
        session_destroy();

        header("Location: ../index.php?account_deleted=success");
        $pdo = null;
        die();

    } catch (PDOException $e) {
        die("Deletion critical error: " . $e->getMessage());
    }
} else {
    header("Location: ../index.php");
    die();
}