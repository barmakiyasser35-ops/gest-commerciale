<?php

session_start();

if(!isset($_SESSION['matricule']))
{
    header("Location: Login.php");
    exit();
}

include("connexion.php");

$sql = "SELECT * FROM produit";
$stmt = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Liste Produits</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#fefae0;
    padding:30px;
}

.container{
    width:95%;
    margin:auto;
}

h2{
    text-align:center;
    color:#283618;
    margin-bottom:25px;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.ajouter{
    text-decoration:none;
    background:#606c38;
    color:white;
    padding:12px 20px;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s;
}

.ajouter:hover{
    background:#283618;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.15);
}

th{
    background:#606c38;
    color:white;
    padding:15px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:nth-child(even){
    background:#fefae0;
}

tr:hover{
    background:#dda15e33;
}

img{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:8px;
    border:2px solid #dda15e;
}

.btn-modifier{
    text-decoration:none;
    background:#dda15e;
    color:#283618;
    padding:8px 12px;
    border-radius:6px;
    font-weight:bold;
    margin-right:5px;
    transition:0.3s;
}

.btn-modifier:hover{
    background:#bc6c25;
    color:white;
}

.btn-supprimer{
    text-decoration:none;
    background:#bc6c25;
    color:white;
    padding:8px 12px;
    border-radius:6px;
    font-weight:bold;
    transition:0.3s;
}

.btn-supprimer:hover{
    background:#283618;
}

.user{
    color:#283618;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="container">

    <h2>Liste des Produits</h2>

    <div class="top-bar">

        <a class="ajouter" href="AjoutProduit.php">
            + Ajouter un produit
        </a>

        <div class="user">
            <?= $_SESSION['nom']." ".$_SESSION['prenom']; ?>
        </div>

    </div>

    <table>

        <tr>
            <th>Code</th>
            <th>Désignation</th>
            <th>Prix</th>
            <th>Stock</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>

        <?php

        while($produit=$stmt->fetch(PDO::FETCH_ASSOC))
        {

        echo "<tr>";

        echo "<td>".$produit['codeprod']."</td>";

        echo "<td>".$produit['designation']."</td>";

        echo "<td>".$produit['prix']." DH</td>";

        echo "<td>".$produit['stock']."</td>";

        echo "<td>
                <img src='images/".$produit['image']."'>
              </td>";

        echo "<td>

                <a class='btn-modifier'
                href='ModifierProduit.php?id=".$produit['codeprod']."'>
                Modifier
                </a>

                <a class='btn-supprimer'
                onclick=\"return confirm('Confirmer la suppression ?')\"
                href='SupprimerProduit.php?id=".$produit['codeprod']."'>
                Supprimer
                </a>

              </td>";

        echo "</tr>";

        }

        ?>

    </table>

</div>

</body>
</html>