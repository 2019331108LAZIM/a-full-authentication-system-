<?php

declare(strict_types=1);

function get_user_by_id(object $pdo, int $id) {
    $query = "SELECT * FROM users WHERE id = :id;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function is_username_duplicate(object $pdo, string $username, int $current_user_id) {
    $query = "SELECT id FROM users WHERE username = :username AND id != :id;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":username", $username);
    $stmt->bindParam(":id", $current_user_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
}

function is_email_duplicate(object $pdo, string $email, int $current_user_id) {
    $query = "SELECT id FROM users WHERE email = :email AND id != :id;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":id", $current_user_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
}

function update_user_profile(object $pdo, int $id, string $username, string $email, ?string $hashed_password) {
    if ($hashed_password !== null) {
        $query = "UPDATE users SET username = :username, email = :email, pwd = :pwd WHERE id = :id;";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":pwd", $hashed_password);
    } else {
        $query = "UPDATE users SET username = :username, email = :email WHERE id = :id;";
        $stmt = $pdo->prepare($query);
    }
    
    $stmt->bindParam(":username", $username);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
}