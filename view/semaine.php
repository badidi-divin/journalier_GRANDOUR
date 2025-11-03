<?php 
session_start(); 
include '../bdd/connexion.php'; 
include '../model/selection_semaine.php'; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Elèves</title>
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
        <h3 class="mb-4">Semaines</h3>

        <div class="card mb-4">
            <div class="card-header"></div>
            <div class="card-body">
                
                
                    <div class="col-auto">
                        <a href="ajout-semaine.php" class="btn btn-primary btn-icon"><i class="bi bi-plus-circle"></i> Ajouter</a>
                    </div>
                  
                   
                
            </div>
        </div>

        <!-- Tableau -->
        <div class="card">
            <div class="card-header">Liste des Semaines</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Date_Debut</th>
                            <th>Date_Fin</th>
                            <th colspan="2" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($et = $resultat->fetch()) { ?>
                            <tr>
                                <td><?= htmlspecialchars($et['id_semaine']) ?></td>
                                <td><?= htmlspecialchars($et['date_debut']) ?></td>
                                <td><?= htmlspecialchars($et['date_fin']) ?></td>
                               
                                <td class="text-center">
                                    <a onclick="return confirm('Confirmer la suppression ?');" href="../model/supprimer-semaine.php?id=<?= urlencode($et['id_semaine']) ?>" class="btn btn-danger btn-sm btn-icon"><i class="bi bi-trash"></i> Supprimer</a>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if ($resultat->rowCount() === 0): ?>
                            <tr>
                                <td colspan="12" class="text-center text-muted">Aucune semaine trouvé.</td>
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
