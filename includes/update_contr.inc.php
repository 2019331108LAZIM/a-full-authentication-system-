<?php

declare(strict_types=1);

function is_update_input_empty(string $username, string $email, string $current_pwd): bool {
    return empty($username) || empty($email) || empty($current_pwd);
}

function is_email_invalid(string $email): bool {
    return !filter_var($email, FILTER_VALIDATE_EMAIL);
}

function is_password_incorrect(string $current_pwd, string $hashed_pwd): bool {
    return !password_verify($current_pwd, $hashed_pwd);
}