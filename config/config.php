<?php
$host = 'localhost';  
$port=8889;      
$dbname = 'Ratopati';    
$username = 'root';        
$password = 'root';             

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());   
}
?>