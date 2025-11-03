<?php
session_start();
$id = 1;
require_once("../bdd/connexion.php");
require_once('../model/selection_salaire-2.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bulletin de Paie - Kairos Academia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../includes/css/bootstrap.css">
    <style>
        @media print {
            @page {
                size: A4 portrait;
                margin: 20mm;
            }
        }

        body {
            background-color: #fff;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }

        .header-title {
            font-size: 28px;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .sub-header {
            font-size: 16px;
            color: #343a40;
            margin-bottom: 30px;
        }

        .card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 40px;
        }

        .card-header {
            background: linear-gradient(to right, #0d6efd, #dc3545);
            color: white;
            font-size: 22px;
            font-weight: bold;
            padding: 12px;
            border-radius: 5px 5px 0 0;
            text-align: center;
        }

        .table td, .table th {
            padding: 10px;
            vertical-align: middle;
        }

        .label {
            font-weight: bold;
            color: #333;
        }

        .value {
            text-align: right;
            font-weight: 500;
            color: #000;
        }

        .signature {
            margin-top: 80px;
            text-align: center;
            font-style: italic;
            color: #6c757d;
        }

        .footer {
            text-align: center;
            margin-top: 50px;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body onload="window.print()">

<div class="header-title">KAIROS ACADEMIA</div>
<div class="sub-header">Bulletin de Paie Mensuel</div>

<?php while ($et = $resultat->fetch()) : ?>
    <div class="card">
        <div class="card-header">Bulletin de Paie</div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <td><span class="label">N° :</span></td>
                    <td class="value"><?= $et['id']; ?></td>
                    <td><span class="label">Matricule :</span></td>
                    <td class="value"><?= $et['matricule']; ?></td>
                </tr>
                <tr>
                    <td><span class="label">Ancienneté :</span></td>
                    <td class="value"><?= $et['anciennete']; ?> ans</td>
                    <td><span class="label">Mois :</span></td>
                    <td class="value"><?= $et['mois']; ?> / 20<?= $et['annee']; ?></td>
                </tr>
                <tr>
                    <td><span class="label">Salaire de Base :</span></td>
                    <td class="value"><?= $et['salbase']; ?> $</td>
                    <td><span class="label">Transport :</span></td>
                    <td class="value"><?= $et['transport']; ?> $</td>
                </tr>
                <tr>
                    <td><span class="label">Prime :</span></td>
                    <td class="value"><?= $et['prime']; ?> $</td>
                    <td><span class="label">IPR :</span></td>
                    <td class="value"><?= $et['ipr']; ?> $</td>
                </tr>
                <tr>
                    <td colspan="3"><span class="label">Salaire Net à Payer :</span></td>
                    <td class="value text-success fw-bold"><?= $et['salnet']; ?> $</td>
                </tr>
            </table>

            <div class="signature">Signature de l’agent</div>
        </div>
    </div>
<?php endwhile; ?>

<div class="footer">Imprimé automatiquement - Kairos Academia &copy; <?= date('Y'); ?></div>

</body>
</html>
