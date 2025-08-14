<?php
/**
 * Connect to the database
 */
require_once 'bootstraps.php';

/**
 * Connect to the database
 */
$conn = new mysqli(
    $config['db']['host'],
    $config['db']['username'],
    $config['db']['password'],
    $config['db']['database']
    
);

/**
 * Check connection
 */
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully";

/**
 * Return connection
 */
return $conn;