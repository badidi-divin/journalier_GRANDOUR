<?php 
session_start(); 
require_once '../bdd/connexion.php';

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
$resultat = $stmt;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des Journaliers</title>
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
        <h3 class="mb-4">Liste des Journaliers</h3>

        <!-- Recherche & Actions -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header">Recherche & Actions</div>
            <div class="card-body">
                <form method="get" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Code journalier</label>
                        <input type="text" name="mot1" class="form-control" placeholder="Ex: J123" value="<?= htmlspecialchars($_GET['mot1'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Fonction</label>
                        <input type="text" name="fonction" class="form-control" placeholder="Ex: Ouvrier" value="<?= htmlspecialchars($_GET['fonction'] ?? '') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date d'embauche</label>
                        <input type="date" name="date_embauche" class="form-control" value="<?= htmlspecialchars($_GET['date_embauche'] ?? '') ?>">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-fill"><i class="bi bi-search"></i> Rechercher</button>
                        <a href="ajout-journalier.php" class="btn btn-primary flex-fill"><i class="bi bi-plus-circle"></i> Ajouter</a>
                        <a href="imprimer.php?mot1=<?= urlencode($_GET['mot1'] ?? '') ?>&fonction=<?= urlencode($_GET['fonction'] ?? '') ?>&date_embauche=<?= urlencode($_GET['date_embauche'] ?? '') ?>"><i class="bi bi-printer"></i> </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tableau -->
        <div class="card shadow-sm">
            <div class="card-header">Résultats</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Nom complet</th>
                            <th>Sexe</th>
                            <th>Téléphone</th>
                            <th>Adresse</th>
                            <th>Date</th>
                            <th colspan="2" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($et = $resultat->fetch()) { ?>
                            <tr>
                                <td><?= htmlspecialchars($et['matricule']) ?></td>
                                <td><?= htmlspecialchars($et['nom'] . ' ' . $et['postnom'] . ' ' . $et['prenom']) ?></td>
                                <td>
                                    <?php if ($et['sexe'] === 'M'): ?>
                                        <span class="badge badge-sexe badge-homme">Homme</span>
                                    <?php else: ?>
                                        <span class="badge badge-sexe badge-femme">Femme</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($et['tel']) ?></td>
                                <td><?= htmlspecialchars($et['adresse']) ?></td>
                                <td><?= htmlspecialchars($et['date']) ?></td>
                                <td class="text-center">
                                    <a href="editer-personnel.php?id=<?= urlencode($et['matricule']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> Éditer</a>
                                </td>
                                <td class="text-center">
                                    <a onclick="return confirm('Confirmer la suppression ?');" href="../model/supprimer-personnel.php?id=<?= urlencode($et['matricule']) ?>" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Supprimer</a>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if ($resultat->rowCount() === 0): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">Aucun journalier trouvé.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
