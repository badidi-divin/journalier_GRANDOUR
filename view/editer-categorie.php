<?php
session_start();
require_once '../bdd/connexion.php';

// Vérification de la présence d’un ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID invalide.');
}

$id = intval($_GET['id']);

// Récupération des données existantes
$stmt = $pdo->prepare("SELECT * FROM categories_agents WHERE id = ?");
$stmt->execute([$id]);
$categorie = $stmt->fetch();

if (!$categorie) {
    die("Catégorie introuvable.");
}

// Mise à jour lors de la soumission
if (isset($_POST['formconnect'])) {
    $designation = htmlspecialchars($_POST['designation']);
    $code_abrege = htmlspecialchars($_POST['code_abrege']);


    $update = $pdo->prepare("UPDATE categories_agents SET designation=?, code_abrege=? WHERE id=?");
    $update->execute([$designation, $code_abrege, $id]);

    echo "<script>alert('Modification effectuée avec succès !');</script>";
    echo "<script>window.location.href='categorie.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion du Personnel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
        }

        .wrapper {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        .sidebar {
            width: 250px;
            background-color: #002147;
            color: white;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
        }

        .sidebar .nav-link {
            color: white;
            padding: 10px 20px;
            display: block;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #c8102e;
            border-radius: 5px;
        }

        .main-content {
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
            color: #c8102e;
        }

        .btn-icon i {
            margin-right: 5px;
        }

        .table th {
            background-color: #dee2e6;
            color: #002147;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .header-bar {
            background-color: white;
            padding: 15px 30px;
            border-bottom: 1px solid #dee2e6;
        }

        .header-bar h5 {
            color: #002147;
            margin: 0;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- Sidebar -->
    <?php
        include 'menu.php';
    ?>
    <!-- Main Content -->
    <div class="main-content">
<div class="container-fluid col-xd-12 col-md-6 col-md-offset-3">
    <div class="card">
        <div class="card-header">
            Edition de la Salle
        </div>
        <div class="card-body">
         <form method="post" action="" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Désignation</label>
        <input type="text" name="designation" class="form-control" value="<?= htmlspecialchars($categorie['designation']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Code Abrégé</label>
        <input type="text" name="code_abrege" class="form-control" value="<?= htmlspecialchars($categorie['code_abrege']) ?>" required>
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-warning" name="formconnect">
            <i class="bi bi-pencil-square"></i> Enregistrer les modifications
        </button>
    </div>
</form>

        </div>
    </div>
</div>

</body>
</html>
