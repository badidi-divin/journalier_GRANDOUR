<?php
require_once '../bdd/connexion.php';

// Traitement des filtres
$requete = "SELECT * FROM personnels WHERE 1=1";
$params = [];

if (!empty($_GET['mot1'])) {
    $requete .= " AND matricule LIKE :code";
    $params['code'] = '%' . $_GET['mot1'] . '%';
}
if (!empty($_GET['fonction'])) {
    $requete .= " AND fonction = :fonction";
    $params['fonction'] = $_GET['fonction'];
}
if (!empty($_GET['date_embauche'])) {
    $requete .= " AND date_embauche = :date_embauche";
    $params['date_embauche'] = $_GET['date_embauche'];
}

$stmt = $pdo->prepare($requete);
$stmt->execute($params);
$eleves = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Impression des Journaliers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2 {
            text-align: center;
            color: #002147;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f0f0f0;
        }
    </style>
</head>
<body>

<div class="no-print text-end mb-3">
    <button onclick="window.print()" class="btn btn-primary">🖨️ Imprimer</button>
    <a href="journalier.php" class="btn btn-secondary">↩️ Retour</a>
</div>

<h2>Liste des Journaliers</h2>

<table>
    <thead>
        <tr>
            <th>Code</th>
            <th>Nom Complet</th>
            <th>Sexe</th>
            <th>Téléphone</th>
            <th>Adresse</th>
            
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($eleves) > 0): ?>
            <?php foreach ($eleves as $et): ?>
                <tr>
                    <td><?= htmlspecialchars($et['matricule']) ?></td>
                    <td><?= htmlspecialchars($et['nom'] . ' ' . $et['postnom'] . ' ' . $et['prenom']) ?></td>
                    <td><?= htmlspecialchars($et['sexe']) ?></td>
                    <td><?= htmlspecialchars($et['tel']) ?></td>
                    <td><?= htmlspecialchars($et['adresse']) ?></td>
                   
                    <td><?= htmlspecialchars($et['date']) ?></td>
                </tr>
            <?php endforeach ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="text-center text-muted">Aucun Journalier trouvé avec ces critères.</td>
            </tr>
        <?php endif ?>
    </tbody>
</table>

</body>
</html>
