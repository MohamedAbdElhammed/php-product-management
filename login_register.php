<?php

session_start();
require_once 'config.php';

// Handle registration
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email =trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 
    $phone = $_POST['phone'];
    $gender = $_POST['gender'] ?? '';

    $checkEmail = $conn->query("SELECT email FROM user WHERE email = '$email'");
    
    if ($checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = 'Email is already registered!';
        // $_SESSION['active_form'] = 'register';
    } else {
        $conn->query("INSERT INTO user (name, email, password, phone, gender) VALUES ('$name', '$email', '$password', '$phone', '$gender')");
    }

    header("Location: register.php"); // register.php
    exit();
}

// Handle login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM user WHERE email = '$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            header("Location: products.php");
            exit();
        }
    }

    $_SESSION['login_error'] = 'Incorrect Email or password';
    header("Location: login.php"); // login.php
    exit();
}
