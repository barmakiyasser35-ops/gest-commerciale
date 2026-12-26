<?php

session_start();

if(!isset($_SESSION['matricule']))
{
    header("Location: Login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Accueil</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#fefae0;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    width:500px;
    background:white;
    padding:40px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    border-top:8px solid #606c38;
}

h2{
    color:#283618;
    margin-bottom:20px;
}

.nom{
    color:#bc6c25;
    font-weight:bold;
}

.info{
    margin-top:15px;
    font-size:18px;
    color:#606c38;
}

.matricule{
    font-weight:bold;
    color:#bc6c25;
}

.btn{
    display:inline-block;
    margin-top:30px;
    text-decoration:none;
    background:#bc6c25;
    color:white;
    padding:12px 25px;
    border-radius:8px;
    transition:0.3s;
}

.btn:hover{
    background:#283618;
}

</style>

</head>
<body>

<div class="container">

    <h2>
        Bienvenue
        <span class="nom">
            <?php echo $_SESSION['nom']." ".$_SESSION['prenom']; ?>
        </span>
    </h2>

    <p class="info">
        Matricule :
        <span class="matricule">
            <?php echo $_SESSION['matricule']; ?>
        </span>
    </p>

    <a href="logout.php" class="btn">
        Déconnexion
    </a>

</div>

</body>
</html>