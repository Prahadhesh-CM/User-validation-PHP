<?php

// index.php – entry point

// Include utilities and data
require_once __DIR__ . '/utils/Validator.php';
require_once __DIR__ . '/utils/FileScanner.php';
require_once __DIR__ . '/utils/helpers.php';

// Load user data
$users = require __DIR__ . '/data/users.php';

// Import classes and functions from the Utils namespace
use Utils\Validator;
use Utils\FileScanner;
use function Utils\printHeader;
use function Utils\printCheck;

// Validate each user
foreach ($users as $user) {
    $username = $user['username'] ?? '';
    $email    = $user['email'] ?? '';
    $password = $user['password'] ?? '';

    printHeader("Validating User: {$username}");

    // Username validation using higher-order function
    $usernameValid = Validator::validate($username, fn($u) => Validator::isValidUsername($u));
    printCheck('Username', $usernameValid);

    // Email validation
    $emailValid = Validator::validate($email, fn($e) => Validator::isValidEmail($e));
    printCheck('Email', $emailValid);

    // Password validation
    $passwordStrong = Validator::validate($password, fn($p) => Validator::isStrongPassword($p));
    printCheck('Password', $passwordStrong);
}

// After validations, scan the project folder
printHeader('Project File Structure');
FileScanner::scanFolder(__DIR__);
