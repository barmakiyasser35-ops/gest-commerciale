<?php

$serveur = "localhost";
$base = "gestcom";
$user = "root";
$pass = "";

try
{
    $conn = new PDO(
        "mysql:host=$serveur;dbname=$base;charset=utf8",
        $user,
        $pass
    );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );
}
catch(PDOException $e)
{
    die("Erreur : " . $e->getMessage());
}

?>