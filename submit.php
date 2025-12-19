<?php
require connect.php ;

//get data from form
$name=trim($_POST['username'] ?? '');
$email=trim($_POST['email'] ?? '');
$message=trim($_POST['message'] ?? '');

//insert data
try {
    $stmt = $pdo->prepare(
    "INSERT INTO users2 (name, email, message)
    VALUES (:name, :email, :message)"
    );
    //execute the statement
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':message' => $message,]
    );
    
    echo "<h2>thanks , $name - your message has been saved </h2>";

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
}
//http://127.0.0.1/Web%20Programming/index.html
