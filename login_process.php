<?php
session_start();
include'connect.php';

if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('location: index.php');
}

if(isset($_POST['login_btn'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $_SESSION['username'] = $username;
        header('location: index.php');
    }else{
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}