<?php

include'connect.php';

session_start();

if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('location: index.php');
}

if(isset($_POST['reg_btn'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users(username, email, password) VALUES('$username', '$email', '$password')";
    $result = $conn->query($sql);

    if($result === TRUE){
        header('location: index.php');
    }else{
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}