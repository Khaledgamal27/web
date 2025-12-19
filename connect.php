<?php
$DB_HOST = '127.0.0.1';
$DB_NAME ='users2';
$DB_USER = 'root';
$DB_PASS = '';//password 

$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";

//optional
//associative array of options
// :: to call a function inside a class or object
$options =[
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    //[key => value]
];

//create a PDO instance
try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}