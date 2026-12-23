<?php
$dns = 'mysql:host=localhost;port=3306;dbname=veillehub;charset=utf8mb4';

try{
    $pdo = new PDO($dns,'root','root',
    [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
    );
}
catch (PDOException $e) {
    die('Impossible de se connecter à la base de données');
}

 ?>