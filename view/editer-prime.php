<?php
session_start();
require_once '../bdd/connexion.php';

// Initialisation
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$designation = '';
$description = '';

// Récupération des données existantes pour pré-remplir
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM types_primes WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        $designation = $row['designation'];
        $description = $row['description'];
    } else {
        echo "<script>alert('Type de prime introuvable !');window.location='type-prime.php';</script>";
        exit();
    }
}

// Traitement de la mise à jour
if (isset($_POST['formconnect'])) {
    $designation = htmlspecialchars($_POST['designation']);
    $description = htmlspecialchars($_POST['description']);

    $update = $pdo->prepare("UPDATE types_primes SET designation = ?, description = ? WHERE id = ?");
    $update->execute([$designation, $description, $id]);

    echo "<script>alert('Modification effectuée avec succès !'); window.location='type-prime.php';</script>";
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

                    Édition du type de Prime
                </div>
                <div class="card-body">
                    <form method="post" action="">
                        <div class="mb-3">
                            <label class="form-label">Désignation</label>
                            <input type="text" name="designation" class="form-control" value="<?= htmlspecialchars($designation) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" required><?= htmlspecialchars($description) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-success" name="formconnect">
                                <i class="bi bi-pencil-square"></i> Modifier
                            </button>
                            <a href="type-prime.php" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
