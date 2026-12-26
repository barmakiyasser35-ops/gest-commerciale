<?php

session_start();
include("connexion.php");

if(isset($_POST['ajouter']))
{

    $codeprod=$_POST['codeprod'];
    $designation=$_POST['designation'];
    $prix=$_POST['prix'];
    $stock=$_POST['stock'];

    $image=$_FILES['image']['name'];
    $tmp=$_FILES['image']['tmp_name'];

    move_uploaded_file(
    $tmp,
    "images/".$image
    );

    $sql="INSERT INTO produit
    VALUES(?,?,?,?,?)";

    $stmt=$conn->prepare($sql);

    $stmt->execute([
    $codeprod,
    $designation,
    $prix,
    $stock,
    $image
    ]);

    header("Location: ListeProduits.php");
    exit();

}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Ajouter Produit</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#fefae0;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.form-container{
    width:450px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    border-top:8px solid #606c38;
}

h2{
    text-align:center;
    color:#283618;
    margin-bottom:25px;
}

label{
    display:block;
    margin-bottom:5px;
    color:#283618;
    font-weight:bold;
}

input{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border:2px solid #dda15e;
    border-radius:8px;
    outline:none;
}

input:focus{
    border-color:#bc6c25;
}

input[type="file"]{
    background:#fefae0;
}

button{
    width:100%;
    padding:12px;
    background:#bc6c25;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#283618;
}

.retour{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    color:#606c38;
    font-weight:bold;
}

.retour:hover{
    color:#bc6c25;
}

</style>

</head>
<body>

<div class="form-container">

    <h2>Ajouter un Produit</h2>

    <form method="post" enctype="multipart/form-data">

        <label>Code Produit</label>
        <input type="number" name="codeprod" required>

        <label>Désignation</label>
        <input type="text" name="designation" required>

        <label>Prix</label>
        <input type="number" step="0.01" name="prix" required>

        <label>Stock</label>
        <input type="number" name="stock" required>

        <label>Image</label>
        <input type="file" name="image" required>

        <button type="submit" name="ajouter">
            Ajouter le Produit
        </button>

    </form>

    <a href="ListeProduits.php" class="retour">
        ← Retour à la liste des produits
    </a>

</div>

</body>
</html>