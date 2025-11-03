<?php
session_start();
require_once '../bdd/connexion.php';

if (!isset($_GET['id'])) {
    die("ID manquant !");
}

$id = (int) $_GET['id'];

// Récupérer les données actuelles
$stmt = $pdo->prepare("SELECT * FROM grille_primes WHERE id = ?");
$stmt->execute([$id]);
$prime = $stmt->fetch();

if (!$prime) {
    die("Grille introuvable !");
}

if (isset($_POST['formedit'])) {
    $type_prime = htmlspecialchars($_POST['type_prime']);
    $fonction = htmlspecialchars($_POST['fonction']);
    $anciennete_min = htmlspecialchars($_POST['anciennete_min']);
    $anciennete_max = htmlspecialchars($_POST['anciennete_max']);
    $montant_base = htmlspecialchars($_POST['montant_base']);
    $pourcentage_majoration = htmlspecialchars($_POST['pourcentage_majoration']);
    $montant_total = $montant_base + (($montant_base * $pourcentage_majoration) / 100);

    $stmt = $pdo->prepare("UPDATE grille_primes SET 
        type_prime = ?, 
        grade = ?, 
        anciennete_min = ?, 
        anciennete_max = ?, 
        montant_base = ?, 
        pourcentage_majoration = ?, 
        montant_total = ?
        WHERE id = ?");

    $stmt->execute([
        $type_prime, $fonction, $anciennete_min, $anciennete_max, 
        $montant_base, $pourcentage_majoration, $montant_total, $id
    ]);

    echo "<script>alert('Modification effectuée avec succès !');</script>";
    echo "<script>window.open('echelonprimes.php','_self');</script>";
    exit();
}
?>

<!-- Formulaire HTML -->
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
            Modification de la Grille de Prime
        </div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Type Prime</label>
                    <select name="type_prime" class="form-control">
                        <?php
                            $req = $pdo->query("SELECT * FROM types_primes");
                            while ($row = $req->fetch()) {
                                $selected = ($row['designation'] == $prime['type_prime']) ? 'selected' : '';
                                echo "<option value='{$row['designation']}' $selected>{$row['designation']}</option>";
                            }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Grade</label>
                    <select name="fonction" class="form-control">
                        <?php
                            $req = $pdo->query("SELECT * FROM categories_agents");
                            while ($row = $req->fetch()) {
                                $val = $row['categorie_principale'] . "-" . $row['designation'];
                                $selected = ($val == $prime['grade']) ? 'selected' : '';
                                echo "<option value='$val' $selected>$val</option>";
                            }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ancienneté Min</label>
                    <input type="number" name="anciennete_min" class="form-control" value="<?= $prime['anciennete_min'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ancienneté Max</label>
                    <input type="number" name="anciennete_max" class="form-control" value="<?= $prime['anciennete_max'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Montant de base</label>
                    <input type="number" name="montant_base" class="form-control" value="<?= $prime['montant_base'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pourcentage majoration (%)</label>
                    <input type="number" name="pourcentage_majoration" class="form-control" value="<?= $prime['pourcentage_majoration'] ?>" required>
                </div>
                <button type="submit" class="btn btn-success" name="formedit">
                    <i class="bi bi-pencil"></i> Modifier
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
