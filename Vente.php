<?php

session_start();

if(!isset($_SESSION['matricule']))
{
    header("Location: Login.php");
    exit();
}

include("connexion.php");

if(!isset($_SESSION['panier']))
{
    $_SESSION['panier'] = [];
}

############################
# AJOUT PANIER
############################

if(isset($_POST['ajouter']))
{
    $codeprod = $_POST['codeprod'];
    $quantite = (int)$_POST['quantite'];

    $sql = "SELECT * FROM produit WHERE codeprod=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$codeprod]);

    $produit = $stmt->fetch(PDO::FETCH_ASSOC);

    if($produit)
    {
        if($quantite > 0 && $quantite <= $produit['stock'])
        {
            $_SESSION['panier'][] = [
                'codeprod'=>$produit['codeprod'],
                'designation'=>$produit['designation'],
                'prix'=>$produit['prix'],
                'quantite'=>$quantite
            ];
        }
        else
        {
            $error = "Quantité invalide ou stock insuffisant";
        }
    }
}

############################
# VALIDATION VENTE
############################

if(isset($_POST['valider']) && !empty($_SESSION['panier']))
{
    $codeclient = $_POST['codeclient'];
    $montantTotal = 0;

    $sql = "INSERT INTO vente(codeclient,datevente,montanttotal)
            VALUES(?,CURDATE(),0)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$codeclient]);

    $codevente = $conn->lastInsertId();

    foreach($_SESSION['panier'] as $ligne)
    {
        $codeprod = $ligne['codeprod'];
        $quantite = $ligne['quantite'];
        $prixvente = $ligne['prix'];

        // stock
        $sql = "SELECT stock FROM produit WHERE codeprod=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$codeprod]);
        $stock = $stmt->fetchColumn();

        if($stock === false) continue;

        if($quantite <= $stock)
        {
            // ligne vente
            $sql = "INSERT INTO lignevente(codevente,codeprod,quantite,prixvente)
                    VALUES(?,?,?,?)";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $codevente,
                $codeprod,
                $quantite,
                $prixvente
            ]);

            // update stock
            $sql = "UPDATE produit SET stock = stock - ? WHERE codeprod=?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$quantite,$codeprod]);

            // total
            $montantTotal += $quantite * $prixvente;
        }
    }

    // update vente
    $sql = "UPDATE vente SET montanttotal=? WHERE codevente=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$montantTotal,$codevente]);

    unset($_SESSION['panier']);

    header("Location: Vente.php");
    exit();
}

############################
# LISTES
############################

$clients = $conn->query("SELECT * FROM client");
$produits = $conn->query("SELECT * FROM produit");

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Vente</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{
    background:#fefae0;
    padding:30px;
}

h2{
    text-align:center;
    color:#283618;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th{
    background:#606c38;
    color:white;
    padding:12px;
}

td{
    padding:10px;
    text-align:center;
}

.btn{
    padding:10px;
    border:none;
    cursor:pointer;
}

.add{
    background:#606c38;
    color:white;
}

.ok{
    background:#bc6c25;
    color:white;
}

</style>

</head>
<body>

<h2>Nouvelle Vente</h2>

<?php if(isset($error)) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>

<form method="post">

<select name="codeclient">

<?php while($c=$clients->fetch(PDO::FETCH_ASSOC)) { ?>
<option value="<?= $c['codeclient'] ?>">
<?= $c['nom']." ".$c['prenom'] ?>
</option>
<?php } ?>

</select>

<br><br>

<select name="codeprod">

<?php while($p=$produits->fetch(PDO::FETCH_ASSOC)) { ?>
<option value="<?= $p['codeprod'] ?>">
<?= $p['designation'] ?> (<?= $p['stock'] ?>)
</option>
<?php } ?>

</select>

<br><br>

<input type="number" name="quantite" >

<br><br>

<button class="btn add" name="ajouter">Ajouter</button>

<hr>

<h3>Panier</h3>

<table>
<tr>
<th>Produit</th>
<th>Prix</th>
<th>Quantité</th>
<th>Total</th>
</tr>

<?php
$total = 0;

if(!empty($_SESSION['panier']))
{
foreach($_SESSION['panier'] as $ligne)
{
$s = $ligne['prix'] * $ligne['quantite'];
$total += $s;
?>

<tr>
<td><?= $ligne['designation'] ?></td>
<td><?= $ligne['prix'] ?></td>
<td><?= $ligne['quantite'] ?></td>
<td><?= $s ?></td>
</tr>

<?php } } ?>

<tr>
<td colspan="3">TOTAL</td>
<td><?= $total ?></td>
</tr>

</table>

<br>

<button class="btn ok" name="valider">
Valider Vente
</button>

</form>

</body>
</html>