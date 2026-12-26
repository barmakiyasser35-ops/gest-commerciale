<?php

session_start();

include("connexion.php");

if(isset($_POST['connecter']))
{
    $matricule = $_POST['matricule'];
    $mdp = $_POST['mdp'];

    $sql = "SELECT * FROM gestionnaire
            WHERE matricule = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$matricule]);

    $gestionnaire = $stmt->fetch(PDO::FETCH_ASSOC);

    if($gestionnaire)
    {
        if(password_verify($mdp, $gestionnaire['mdp']))
        {
            $_SESSION['matricule'] = $gestionnaire['matricule'];
            $_SESSION['nom'] = $gestionnaire['nom'];
            $_SESSION['prenom'] = $gestionnaire['prenom'];

            header("Location: accueil.php");
            exit();
        }
        else
        {
            $erreur = "Mot de passe incorrect";
        }
    }
    else
    {
        $erreur = "Matricule introuvable";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Connexion</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#fefae0;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    width:420px;
    background:white;
    padding:35px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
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
    padding:12px;
    margin-bottom:15px;
    border:2px solid #dda15e;
    border-radius:8px;
    outline:none;
    transition:0.3s;
}

input:focus{
    border-color:#bc6c25;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#bc6c25;
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#283618;
}

.erreur{
    background:#bc6c25;
    color:white;
    padding:10px;
    border-radius:8px;
    text-align:center;
    margin-bottom:15px;
}

.logo{
    text-align:center;
    font-size:50px;
    margin-bottom:15px;
}

.sous-titre{
    text-align:center;
    color:#606c38;
    margin-bottom:20px;
}

</style>

</head>
<body>

<div class="container">

    <div class="logo">🔐</div>

    <h2>Connexion Gestionnaire</h2>

    <p class="sous-titre">
        Accédez à votre espace de gestion
    </p>

    <?php
    if(isset($erreur))
    {
        echo "<div class='erreur'>$erreur</div>";
    }
    ?>

    <form method="post">

        <label>Matricule</label>

        <input type="number"
               name="matricule"
               placeholder="Saisir votre matricule"
               required>

        <label>Mot de passe</label>

        <input type="password"
               name="mdp"
               placeholder="Saisir votre mot de passe"
               required>

        <button type="submit" name="connecter">
            Se connecter
        </button>

    </form>

</div>

</body>
</html>