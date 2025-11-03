<?php
session_start();
require_once '../bdd/connexion.php';

if (!isset($_SESSION['nom'])) {
    header('location:../index.php');
    exit();
}

// Statistiques générales
$totalPersonnel = $pdo->query("SELECT COUNT(*) FROM personnels")->fetchColumn();
$totalSemaines = $pdo->query("SELECT COUNT(*) FROM semaine")->fetchColumn();

// Chargement des services
$services = $pdo->query("SELECT * FROM service")->fetchAll(PDO::FETCH_ASSOC);

// Filtres dynamiques
$conditions = [];
$params = [];
$joins = "INNER JOIN personnels p ON p.matricule = presence.code_journalier
          INNER JOIN service s ON s.id = presence.id_service";

if (!empty($_GET['service'])) {
    $conditions[] = "s.id = :service";
    $params['service'] = $_GET['service'];
}
if (!empty($_GET['debut']) && !empty($_GET['fin'])) {
    $conditions[] = "DATE(presence.dates) BETWEEN :debut AND :fin";
    $params['debut'] = $_GET['debut'];
    $params['fin'] = $_GET['fin'];
}
$where = $conditions ? "WHERE " . implode(" AND ", $conditions) : "";

// Requêtes statistiques filtrées
function getCount($pdo, $joins, $where, $params, $statut = null) {
    $sql = "SELECT COUNT(*) FROM presence $joins";
    if ($where || $statut) {
        $sql .= " " . ($where ? $where : "WHERE 1=1");
        if ($statut) $sql .= " AND presence.statut = :statut";
    }
    $stmt = $pdo->prepare($sql);
    if ($statut) $params['statut'] = $statut;
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

$totalPresence = getCount($pdo, $joins, $where, $params);
$nbPresent = getCount($pdo, $joins, $where, $params, 'Present');
$nbRetard = getCount($pdo, $joins, $where, $params, 'Retard');
$nbAbsent = getCount($pdo, $joins, $where, $params, 'Absent');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord - Présences</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
        }

        .sidebar {
            width: 240px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            background-color: #002147;
            padding-top: 20px;
            color: white;
        }

        .sidebar a {
            color: #ccc;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #c8102e;
            color: #fff;
        }

        .content {
            margin-left: 240px;
            padding: 30px;
        }

        .card-header {
            background: linear-gradient(to right, #002147, #c8102e);
            color: #fff;
            font-weight: bold;
        }

        .card-body h3 {
            font-size: 2.5rem;
            color: #002147;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <?php include 'menu.php'; ?>
</div>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">👋 Bonjour, <?= htmlspecialchars($_SESSION['nom']) ?></h2>
            <p class="text-muted">Bienvenue sur le tableau de bord des présences journalières</p>
        </div>
    </div>

    <!-- 🔎 Filtres -->
    <form method="GET" class="row g-3 mb-4 bg-white p-3 rounded shadow-sm">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Service</label>
            <select name="service" class="form-select">
                <option value="">-- Tous les services --</option>
                <?php foreach ($services as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= (isset($_GET['service']) && $_GET['service'] == $s['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['nom_service']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">Date début</label>
            <input type="date" name="debut" class="form-control" value="<?= $_GET['debut'] ?? '' ?>">
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">Date fin</label>
            <input type="date" name="fin" class="form-control" value="<?= $_GET['fin'] ?? '' ?>">
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100 me-2">
                <i class="bi bi-funnel-fill me-1"></i> Filtrer
            </button>
        </div>
        <div class="col-md-12 d-flex justify-content-end">
            <a href="tableau_de_bord.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-repeat me-1"></i> Réinitialiser
            </a>
        </div>
    </form>

    <!-- 📝 Résumé des filtres -->
    <?php if (!empty($_GET['service']) || !empty($_GET['debut']) || !empty($_GET['fin'])): ?>
        <div class="alert alert-info d-flex align-items-center justify-content-between">
            <div>
                <strong>Filtres appliqués :</strong>
                <?php if (!empty($_GET['service'])): ?>
                    <span class="badge bg-primary">Service ID : <?= $_GET['service'] ?></span>
                <?php endif; ?>
                <?php if (!empty($_GET['debut']) && !empty($_GET['fin'])): ?>
                    <span class="badge bg-success">Période : <?= $_GET['debut'] ?> → <?= $_GET['fin'] ?></span>
                <?php endif; ?>
            </div>
            <a href="tableau_de_bord.php" class="btn btn-sm btn-outline-light">❌ Enlever les filtres</a>
        </div>
    <?php endif; ?>

    <!-- 📊 Statistiques -->
    <div class="row g-4">
        <?php
        $stats = [
            ['icon' => 'bi-people-fill', 'label' => 'Journaliers', 'value' => $totalPersonnel, 'color' => 'primary'],
            ['icon' => 'bi-calendar-week', 'label' => 'Semaines', 'value' => $totalSemaines, 'color' => 'info'],
            ['icon' => 'bi-clipboard-check', 'label' => 'Présences', 'value' => $totalPresence, 'color' => 'secondary'],
            ['icon' => 'bi-check-circle-fill', 'label' => 'Présents', 'value' => $nbPresent, 'color' => 'success'],
            ['icon' => 'bi-x-circle-fill', 'label' => 'Absents', 'value' => $nbAbsent, 'color' => 'danger'],
        ];
        foreach ($stats as $stat) :
        ?>
            <div class="col-md-4 col-lg-3">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="bi <?= $stat['icon'] ?> fs-1 text-<?= $stat['color'] ?>"></i>
                        </div>
                        <h4 class="fw-bold"><?= $stat['value'] ?></h4>
                        <p class="text-muted mb-0"><?= $stat['label'] ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
