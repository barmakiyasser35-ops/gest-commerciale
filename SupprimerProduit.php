<?php

session_start();

if(!isset($_SESSION['matricule']))
{
    header("Location: Login.php");
    exit();
}

include("connexion.php");

$id=$_GET['id'];

$sql="SELECT image
FROM produit
WHERE codeprod=?";

$stmt=$conn->prepare($sql);
$stmt->execute([$id]);

$p=$stmt->fetch(PDO::FETCH_ASSOC);

if($p)
{

if(file_exists("images/".$p['image']))
{
    unlink("images/".$p['image']);
}

$sql="DELETE FROM produit
WHERE codeprod=?";

$stmt=$conn->prepare($sql);
$stmt->execute([$id]);

}

header("Location: ListeProduits.php");
exit();

?>