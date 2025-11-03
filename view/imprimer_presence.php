<?php 
session_start(); 
include '../bdd/connexion.php'; 

$conditions = [];
$params = [];

if (!empty($_GET['mot1'])) {
    $conditions[] = "p.code_journalier LIKE :mot1";
    $params['mot1'] = "%" . $_GET['mot1'] . "%";
}
if (!empty($_GET['statut'])) {
    $conditions[] = "p.statut = :statut";
    $params['statut'] = $_GET['statut'];
}
if (!empty($_GET['service'])) {
    $conditions[] = "p.id_service = :service";
    $params['service'] = $_GET['service'];
}
if (!empty($_GET['jour'])) {
    $conditions[] = "p.id_jour = :jour";
    $params['jour'] = $_GET['jour'];
}
if (!empty($_GET['semaine'])) {
    $conditions[] = "p.id_semaine = :semaine";
    $params['semaine'] = $_GET['semaine'];
}
if (!empty($_GET['debut']) && !empty($_GET['fin'])) {
    $conditions[] = "p.dates BETWEEN :debut AND :fin";
    $params['debut'] = $_GET['debut'];
    $params['fin'] = $_GET['fin'];
}

$where = count($conditions) > 0 ? "WHERE " . implode(" AND ", $conditions) : "";

$query = "SELECT p.*, pers.nom, pers.postnom, s.nom_service 
          FROM presence p
          LEFT JOIN personnels pers ON p.code_journalier = pers.matricule
          LEFT JOIN service s ON p.id_service = s.id
          $where
          ORDER BY p.id_presence DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$resultat = $stmt;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport - GRANDOUR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            #print-btn {
                display: none;
            }
        }
        body {
            font-family: 'Segoe UI', sans-serif;
            font-size: 13px;
            background-color: white;
            color: #000;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            margin-bottom: 30px;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            color: #002147;
            font-weight: bold;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            font-size: 14px;
        }
        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
        }
        table.table {
            width: 100%;
        }
        .table th, .table td {
            text-align: center;
            vertical-align: middle;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>GRANDOUR</h2>
        <p>Fiche de présence des journaliers (filtrée)</p>
        <p>Année : <?= date('Y') ?></p>
    </div>

    <div class="text-center mb-3">
        <button id="print-btn" class="btn btn-primary" onclick="window.print();">
            <i class="bi bi-printer"></i> Imprimer
        </button>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-secondary">
            <tr>
                <th>N°</th>
                <th>Journalier</th>
                <th>Service</th>
                <th>Semaine</th>
                <th>Jour</th>
                <th>Statut</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($et = $resultat->fetch()): ?>
                <tr>
                    <td><?= $et['id_presence'] ?></td>
                    <td><?= htmlspecialchars($et['code_journalier']) ?> - <?= htmlspecialchars($et['nom']) ?> <?= htmlspecialchars($et['postnom']) ?></td>
                    <td><?= htmlspecialchars($et['nom_service'] ?? 'Non défini') ?></td>
                    <td>
                        <?php
                            $sem = $pdo->query("SELECT * FROM semaine WHERE id_semaine = '{$et['id_semaine']}'")->fetch();
                            echo "Du " . $sem['date_debut'] . " au " . $sem['date_fin'];
                        ?>
                    </td>
                    <td>
                        <?php
                            $jour = $pdo->query("SELECT * FROM jour WHERE id_jour = '{$et['id_jour']}'")->fetch();
                            echo $jour['nom_jour'];
                        ?>
                    </td>
                    <td>
                        <span class="badge bg-<?= $et['statut'] === 'Present' ? 'success' : ($et['statut'] === 'Retard' ? 'warning' : 'danger') ?>">
                            <?= $et['statut'] ?>
                        </span>
                    </td>
                    <td><?= $et['dates'] ?></td>
                </tr>
            <?php endwhile ?>
            <?php if ($resultat->rowCount() === 0): ?>
                <tr><td colspan="7" class="text-center text-muted">Aucune présence trouvée.</td></tr>
            <?php endif ?>
        </tbody>
    </table>

    <div class="mt-5" style="display: flex; justify-content: space-between;">
        <div style="text-align: center;">
            <p>Fait à Kinshasa, le <?= date('d/m/Y') ?></p>
            <p><strong>Responsable RH</strong></p><br><br>
            <p>Signature</p>
        </div>
        <div style="text-align: center;">
            <p><strong>Directeur Général</strong></p><br><br><br>
            <p>Signature</p>
        </div>
    </div>

</body>
</html>
