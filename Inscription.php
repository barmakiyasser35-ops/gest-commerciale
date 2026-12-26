<?php

include("connexion.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

$message = "";

if(isset($_POST['ajouter']))
{
    $matricule = $_POST['matricule'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];

    $mdp = password_hash($_POST['mdp'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO gestionnaire(matricule, mdp, nom, prenom, email)
            VALUES(?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $matricule,
        $mdp,
        $nom,
        $prenom,
        $email
    ]);

    try
    {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'barmakiyasser35@gmail.com';
        $mail->Password = 'djqvlzxxcvvqolzv';

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom(
            'barmakiyasser35@gmail.com',
            'Gestion des Gestionnaires'
        );

        $mail->addAddress(
            $email,
            $nom
        );

        $mail->isHTML(true);

        $mail->Subject = 'Bienvenue';

        $mail->Body = "
        <h2>Bonjour $nom</h2>

        <p>Votre compte gestionnaire a été créé avec succès.</p>

        <p>Matricule : $matricule</p>
        ";
        
        
        $mail->send();

        $message = "Gestionnaire ajouté et email envoyé avec succès.";

    }
    catch(Exception $e)
    {
        $message = "Gestionnaire ajouté mais email non envoyé : " . $mail->ErrorInfo;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Inscription Gestionnaire</title>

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
    width:450px;
    background:white;
    padding:35px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.15);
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
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#bc6c25;
    color:white;
    font-size:16px;
    cursor:pointer;
}

.success{
    background:#606c38;
    color:white;
    padding:10px;
    border-radius:8px;
    text-align:center;
    margin-bottom:15px;
}

</style>

</head>
<body>

<div class="container">

<h2>Inscription Gestionnaire</h2>

<?php
if(!empty($message))
{
    echo "<div class='success'>$message</div>";
}
?>

<form method="post">

<label>Matricule</label>
<input type="number" name="matricule" required>

<label>Nom</label>
<input type="text" name="nom" required>

<label>Prénom</label>
<input type="text" name="prenom" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Mot de passe</label>
<input type="password" name="mdp" required>

<button type="submit" name="ajouter">
Ajouter le gestionnaire
</button>

</form>

</div>

</body>
</html>