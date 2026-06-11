<?php

declare(strict_types=1);

function is_username_wrong(bool| array $result )
{
    if (!$result) {
        return true;
    }
    return false;
}

function is_password_wrong(string $pwd, string $hashed_pwd)
{
    if (!password_verify($pwd, $hashed_pwd)) {
        return true;
    }
     return false;
}

function is_input_empty(string $username, string $pwd)
{
   if (empty($username) || empty($pwd)) {
       return true;
   }
   return false ;
}