<?php

session_start();

if(!isset($_SESSION['matricule']))
{
    header("Location: Login.php");
    exit();
}

include("connexion.php");

$ventes = [];

if(isset($_POST['rechercher']))
{
    $date1 = $_POST['date1'];
    $date2 = $_POST['date2'];

    $sql = "SELECT
                v.codevente,
                c.nom,
                c.prenom,
                v.datevente,
                v.montanttotal
            FROM vente v
            INNER JOIN client c
            ON v.codeclient = c.codeclient
            WHERE v.datevente BETWEEN ? AND ?
            ORDER BY v.datevente";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$date1,$date2]);

    $ventes = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Liste des ventes</title>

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
    margin-bottom:30px;
}

.form-recherche{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.15);
    margin-bottom:25px;
}

.form-row{
    display:flex;
    gap:20px;
    align-items:end;
    flex-wrap:wrap;
}

.groupe{
    display:flex;
    flex-direction:column;
}

label{
    margin-bottom:5px;
    font-weight:bold;
    color:#283618;
}

input[type="date"]{
    padding:10px;
    border:2px solid #dda15e;
    border-radius:8px;
}

.btn-rechercher{
    padding:10px 20px;
    border:none;
    border-radius:8px;
    background:#606c38;
    color:white;
    cursor:pointer;
    font-weight:bold;
    transition:0.3s;
}

.btn-rechercher:hover{
    background:#283618;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 5px 15px rgba(0,0,0,0.15);
    border-radius:10px;
    overflow:hidden;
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

.total{
    color:#bc6c25;
    font-weight:bold;
}

.btn-pdf{
    margin-top:20px;
    padding:12px 25px;
    border:none;
    border-radius:8px;
    background:#bc6c25;
    color:white;
    cursor:pointer;
    font-weight:bold;
    transition:0.3s;
}

.btn-pdf:hover{
    background:#283618;
}

.message{
    text-align:center;
    color:#bc6c25;
    font-size:18px;
    margin-top:20px;
}

</style>

</head>
<body>

<div class="container">

    <h2>Liste des ventes</h2>

    <div class="form-recherche">

        <form method="post">

            <div class="form-row">

                <div class="groupe">
                    <label>Date début</label>
                    <input type="date"
                           name="date1"
                           required>
                </div>

                <div class="groupe">
                    <label>Date fin</label>
                    <input type="date"
                           name="date2"
                           required>
                </div>

                <button class="btn-rechercher"
                        type="submit"
                        name="rechercher">
                    Rechercher
                </button>

            </div>

        </form>

    </div>

    <?php if(!empty($ventes)) { ?>

    <table>

        <tr>
            <th>Code Vente</th>
            <th>Client</th>
            <th>Date Vente</th>
            <th>Montant Total</th>
        </tr>

        <?php

        $somme = 0;

        foreach($ventes as $v)
        {
            $somme += $v['montanttotal'];

            echo "<tr>";

            echo "<td>".$v['codevente']."</td>";

            echo "<td>".
                 $v['nom']." ".
                 $v['prenom'].
                 "</td>";

            echo "<td>".$v['datevente']."</td>";

            echo "<td class='total'>".
                 number_format($v['montanttotal'],2).
                 " DH</td>";

            echo "</tr>";
        }

        ?>

        <tr>

            <td colspan="3">
                <strong>Total Général</strong>
            </td>

            <td class="total">
                <?= number_format($somme,2) ?> DH
            </td>

        </tr>

    </table>

    <form action="pdf_ventes.php" method="post">

        <input type="hidden"
               name="date1"
               value="<?= $date1 ?>">

        <input type="hidden"
               name="date2"
               value="<?= $date2 ?>">

        <button class="btn-pdf" type="submit">
            Générer PDF
        </button>

    </form>

    <?php } elseif(isset($_POST['rechercher'])) { ?>

        <p class="message">
            Aucune vente trouvée pour cette période.
        </p>

    <?php } ?>

</div>

</body>
</html>