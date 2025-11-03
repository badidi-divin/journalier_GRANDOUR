<?php
session_start();
require_once '../bdd/connexion.php';
require_once('../model/imprimer-presence.php'); // doit contenir $ps avec les résultats filtrés
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport de prestation - GRANDOUR</title>
    <link rel="stylesheet" href="../includes/css/bootstrap.css">
    <style>
        @media print {
            #print-btn {
                display: none;
            }
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            font-size: 13px;
            background: white;
            color: #000;
        }

        .entete {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .entete h2 {
            margin: 0;
            font-weight: bold;
            text-transform: uppercase;
            color: #002147;
        }

        .entete p {
            margin: 0;
            font-size: 14px;
        }

        .rapport-title {
            text-align: center;
            font-weight: bold;
            margin-top: 20px;
            font-size: 18px;
            text-decoration: underline;
        }

        table.table {
            margin-top: 20px;
            width: 100%;
        }

        .table th, .table td {
            vertical-align: middle;
            text-align: center;
        }

        .footer-signature {
            margin-top: 80px;
            display: flex;
            justify-content: space-between;
            padding: 0 50px;
        }

        .footer-signature div {
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="entete">
        <h2>GRANDOUR</h2>
        <p>Rapport de prestation des journaliers</p>
        <p>Année : <?= date('Y') ?></p>
    </div>

    <div class="rapport-title">
        FICHE DE PRÉSENCE GLOBALE (Triée)
    </div>

    <div class="container-fluid">
        <table class="table table-bordered table-striped">
            <thead class="table-secondary">
                <tr>
                    <th>Matricule</th>
                    <th>Nombre de prestations</th>
                    <th>Mois</th>
                    <th>Année</th>
                    <th>Date d’enregistrement</th>
                    <th>Observation</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($et = $ps->fetch()): ?>
                    <tr>
                        <td><?= htmlspecialchars($et['matr_enseignant']) ?></td>
                        <td><?= htmlspecialchars($et['nbre_prest']) ?></td>
                        <td><?= htmlspecialchars($et['mois']) ?></td>
                        <td><?= htmlspecialchars($et['annee']) ?></td>
                        <td><?= htmlspecialchars($et['date_enreg']) ?></td>
                        <td><?= htmlspecialchars($et['obsr']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="text-center mt-4">
            <button id="print-btn" onclick="window.print();" class="btn btn-primary">
                <i class="bi bi-printer"></i> Imprimer
            </button>
        </div>
    </div>

    <div class="footer-signature">
        <div>
            <p>Fait à Kinshasa, le <?= date('d/m/Y') ?></p>
            <p><strong>Responsable RH</strong></p>
            <br><br><br>
            <p>Signature</p>
        </div>
        <div>
            <p><strong>Directeur Général</strong></p>
            <br><br><br>
            <p>Signature</p>
        </div>
    </div>

</body>
</html>
