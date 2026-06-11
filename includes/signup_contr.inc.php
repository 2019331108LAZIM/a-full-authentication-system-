<?php

declare(strict_types=1); 


function is_input_empty(string $username, string $pwd, string $email)
{
   if (empty($username) || empty($pwd) || empty($email)) {
       return true;
   }
   return false ;
}


function is_email_invalid(string $email) 
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return true;
    }
    return false;
}

function is_username_taken(object $pdo, string $username)
{
    $result = get_username($pdo, $username);
    if ($result) {
        return true;
    }
    return false;
}

function is_email_registered(object $pdo, string $email)
{
    $result = get_email($pdo, $email);
    if ($result) {
        return true;
    }
    return false;
}

function create_user(object $pdo, string $username, string $pwd, string $email)
{
    set_user($pdo, $username, $pwd, $email);
}

