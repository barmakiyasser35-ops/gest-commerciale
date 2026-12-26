<?php

session_start();
include("connexion.php");

$id = $_GET['id'];

// récupérer produit
$sql = "SELECT * FROM produit WHERE codeprod=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$p)
{
    die("Produit introuvable");
}

if(isset($_POST['modifier']))
{

    $designation = $_POST['designation'];
    $prix = $_POST['prix'];
    $stock = $_POST['stock'];

    $image = $p['image']; // image par défaut = ancienne

    // SI nouvelle image
    if(!empty($_FILES['image']['name']))
    {

        $tmp = $_FILES['image']['tmp_name'];
        $newImage = $_FILES['image']['name'];

        // 1. vérifier dossier images
        if(!is_dir("images"))
        {
            mkdir("images", 0777, true);
        }

        // 2. supprimer ancienne image si elle existe
        if(!empty($p['image']) && file_exists("images/".$p['image']))
        {
            unlink("images/".$p['image']);
        }

        // 3. déplacer nouvelle image
        if(move_uploaded_file($tmp, "images/".$newImage))
        {
            $image = $newImage;
        }
    }

    // update produit
    $sql = "UPDATE produit
            SET designation=?,
                prix=?,
                stock=?,
                image=?
            WHERE codeprod=?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $designation,
        $prix,
        $stock,
        $image,
        $id
    ]);

    header("Location: ListeProduits.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Modifier Produit</title>

<style>

body{
    font-family:Arial;
    background:#fefae0;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.form{
    background:white;
    padding:25px;
    border-radius:12px;
    width:400px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    border-top:6px solid #606c38;
}

h2{
    text-align:center;
    color:#283618;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:2px solid #dda15e;
    border-radius:8px;
}

button{
    width:100%;
    padding:10px;
    background:#bc6c25;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

button:hover{
    background:#283618;
}

img{
    width:100px;
    margin-top:10px;
    border-radius:8px;
    border:2px solid #dda15e;
}

</style>

</head>
<body>

<div class="form">

<h2>Modifier Produit</h2>

<form method="post" enctype="multipart/form-data">

    Désignation
    <input type="text" name="designation" value="<?= $p['designation'] ?>" required>

    Prix
    <input type="number" step="0.01" name="prix" value="<?= $p['prix'] ?>" required>

    Stock
    <input type="number" name="stock" value="<?= $p['stock'] ?>" required>

    Image (optionnel)
    <input type="file" name="image">

    <p>Image actuelle :</p>
    <img src="images/<?= $p['image'] ?>">

    <button type="submit" name="modifier">
        Modifier
    </button>

</form>

</div>

</body>
</html>