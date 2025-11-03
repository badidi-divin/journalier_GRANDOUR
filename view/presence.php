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

// Requête principale
$query = "SELECT p.*, pers.nom, pers.postnom, s.nom_service 
          FROM presence p
          LEFT JOIN personnels pers ON p.code_journalier = pers.matricule
          LEFT JOIN service s ON p.id_service = s.id
          $where
          ORDER BY p.id_presence DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$resultat = $stmt;

$jours = $pdo->query("SELECT * FROM jour")->fetchAll();
$semaines = $pdo->query("SELECT * FROM semaine")->fetchAll();
$services = $pdo->query("SELECT * FROM service")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Présences</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background-color: #f0f2f5;
}
.wrapper {
    display: flex;
    height: 100vh;
    overflow: hidden;
}

/* Sidebar */
.sidebar {
    width: 240px;
    background: #002147;
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    overflow-y: auto;
}
.sidebar h4 {
    text-align: center;
    padding: 20px 10px;
    font-size: 16px;
    font-weight: bold;
    border-bottom: 1px solid rgba(255,255,255,0.2);
}
.sidebar .profile {
    text-align: center;
    padding: 20px 0;
}
.sidebar .profile img {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    border: 2px solid #fff;
}
.sidebar .profile p {
    margin-top: 10px;
    font-weight: bold;
}
.sidebar .nav-link {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: #ddd;
    font-size: 15px;
    transition: all 0.3s;
}
.sidebar .nav-link i {
    margin-right: 10px;
    font-size: 18px;
}
.sidebar .nav-link:hover {
    background: #c8102e;
    color: #fff;
    transform: translateX(5px);
}
.sidebar .nav-link.active {
    background: #ff1e40;
    color: #fff;
    font-weight: bold;
}
.logout {
    margin: 15px;
    padding: 12px;
    background: #dc3545;
    color: #fff;
    border-radius: 8px;
    text-align: center;
    font-weight: bold;
    text-decoration: none;
    transition: 0.3s;
}
.logout:hover {
    background: #a71d2a;
}

/* Main */
.main-content {
    margin-left: 240px;
    flex-grow: 1;
    padding: 30px;
    overflow-y: auto;
}
.card-header {
    background: linear-gradient(90deg, #002147, #c8102e);
    color: #fff;
    font-weight: bold;
}
h3 {
    color: #002147;
    font-weight: bold;
}

/* Table */
.table th {
    background-color: #002147;
    color: #fff;
    position: sticky;
    top: 0;
    z-index: 1;
}
.table-hover tbody tr:hover {
    background-color: #e9ecef;
}
.badge-sexe {
    padding: 5px 10px;
    border-radius: 12px;
    font-weight: bold;
}
.badge-homme {
    background: #0d6efd;
    color: #fff;
}
.badge-femme {
    background: #e83e8c;
    color: #fff;
}

/* Form actions */
.form-label {
    font-weight: 500;
}
.btn i {
    margin-right: 5px;
}
</style>
</head>
<body>
<div class="wrapper">
    <!-- Sidebar -->
    <?php $pageActive = basename($_SERVER['PHP_SELF']); ?>
    <div class="sidebar">
        <?php include 'menu.php'; ?>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h3 class="mb-4">Filtrage des Présences</h3>

        <form method="get" class="row g-2 mb-4">
            <div class="col-md-3">
                <input type="text" name="mot1" class="form-control" placeholder="Code Journalier" value="<?= htmlspecialchars($_GET['mot1'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <select name="statut" class="form-select">
                    <option value="">-- Statut --</option>
                    <option value="Present" <?= ($_GET['statut'] ?? '') == 'Present' ? 'selected' : '' ?>>Présent</option>
                    <option value="Retard" <?= ($_GET['statut'] ?? '') == 'Retard' ? 'selected' : '' ?>>Retard</option>
                    <option value="Absent" <?= ($_GET['statut'] ?? '') == 'Absent' ? 'selected' : '' ?>>Absent</option>
                </select>
            </div>
            <select name="service" class="form-select">
                <option value="">-- Service --</option>
                <?php foreach ($services as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= ($_GET['service'] ?? '') == $s['id'] ? 'selected' : '' ?>>
                        <?= $s['nom_service'] ?>
                    </option>
                <?php endforeach ?>
            </select>

            <div class="col-md-3">
                <select name="jour" class="form-select">
                    <option value="">-- Jour --</option>
                    <?php foreach ($jours as $j): ?>
                        <option value="<?= $j['id_jour'] ?>" <?= ($_GET['jour'] ?? '') == $j['id_jour'] ? 'selected' : '' ?>><?= $j['nom_jour'] ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="semaine" class="form-select">
                    <option value="">-- Semaine --</option>
                    <?php foreach ($semaines as $s): ?>
                        <option value="<?= $s['id_semaine'] ?>" <?= ($_GET['semaine'] ?? '') == $s['id_semaine'] ? 'selected' : '' ?>>
                            Du <?= $s['date_debut'] ?> au <?= $s['date_fin'] ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="debut" class="form-control" value="<?= $_GET['debut'] ?? '' ?>">
            </div>
            <div class="col-md-3">
                <input type="date" name="fin" class="form-control" value="<?= $_GET['fin'] ?? '' ?>">
            </div>
            <div class="col-md-12 text-end">
                <button type="submit" class="btn btn-primary">Filtrer</button>
                <a href="ajout-Presence.php" class="btn btn-secondary">Ajouter</a>
                <a href="?" class="btn btn-secondary">Réinitialiser</a>
                <a href="imprimer_presence.php?<?= http_build_query($_GET) ?>" class="btn btn-danger">
                <i class="bi bi-printer"></i> Imprimer
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
    <thead class="table-secondary">
        <tr>
            <th>N°</th>
            <th>Journalier</th>
            <th>Service</th>
            <th>Semaine</th>
            <th>Jour</th>
            <th>Statut</th>
            <th>Montant(FC)</th>
            <th>Observation</th>
          
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($et = $resultat->fetch()): ?>
            <tr>
                <td><?= $et['id_presence']; ?></td>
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
                 <td><?= htmlspecialchars($et['montant']) ?></td>
                <td><?= ($et['observation']) ?></td>
                 
                <td><?= $et['dates'] ?></td>
                <td><a href="editer-presence.php?id=<?= $et['id_presence'];  ?>" class="btn btn-success"><i class="bi bi-pencil"></i></a><a onclick="return confirm('Etes-vous sûr???')" href="../model/supprimer-presence.php?id=<?= $et['id_presence'] ?>" class="btn btn-danger"><i class="bi bi-trash"></i></a></td>
            </tr>
        <?php endwhile ?>
        <?php if ($resultat->rowCount() === 0): ?>
            <tr><td colspan="7" class="text-center text-muted">Aucune présence trouvée.</td></tr>
        <?php endif ?>
    </tbody>
</table>

        </div>
    </div>
</div>
</body>
</html>
