<?php
	session_start();
 require_once('../bdd/connexion.php');

if (isset($_POST['formconnect'])) {
    // Lecture et nettoyage des données utilisateur
    $type_prime = htmlspecialchars($_POST['type_prime']);
    $fonction = htmlspecialchars($_POST['fonction']);
    $anciennete_min = (int)$_POST['anciennete_min'];
    $anciennete_max = (int)$_POST['anciennete_max'];
    $montant_base = (float)$_POST['montant_base'];
    $pourcentage_majoration = (float)$_POST['pourcentage_majoration'];

    // Calcul du montant total
    $montant_total = $montant_base + (($montant_base * $pourcentage_majoration) / 100);

    try {
        // Insertion dans grille_primes
        $ps = $pdo->prepare("INSERT INTO grille_primes(type_prime, grade, anciennete_min, anciennete_max, montant_base, pourcentage_majoration, montant_total) 
                             VALUES (?, ?, ?, ?, ?, ?, ?)");
        $ps->execute([$type_prime, $fonction, $anciennete_min, $anciennete_max, $montant_base, $pourcentage_majoration, $montant_total]);

        echo "<script>alert('Enregistrement effectué avec succès !'); window.location='echelonprimes.php';</script>";
        exit();
    } catch (PDOException $e) {
        $erreur = "Erreur lors de l'enregistrement : " . $e->getMessage();
    }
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
            Ajout de la Grille de Prime
        </div>
        <div class="card-body">
            <form method="post" action="" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Type Prime</label>
                    <select name="type_prime" class="form-control" required>
                        <?php
                        $requete = "SELECT * FROM types_primes";
                        $req = $pdo->query($requete);
                        while ($data = $req->fetch()) {
                            echo "<option value='" . $data['designation'] . "'>" . $data['designation'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Fonction</label>
                    <select name="fonction" class="form-control" required>
                        <?php
                        $requete = "SELECT * FROM categories_agents";
                        $req = $pdo->query($requete);
                        while ($data = $req->fetch()) {
                            echo "<option value='" . $data['categorie_principale'] . "-" . $data['designation'] . "'>" . $data['categorie_principale'] . " - " . $data['designation'] . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ancienneté Min (années)</label>
                    <input type="number" name="anciennete_min" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ancienneté Max (années)</label>
                    <input type="number" name="anciennete_max" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Montant de base (CDF)</label>
                    <input type="number" name="montant_base" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pourcentage de majoration (%)</label>
                    <input type="number" name="pourcentage_majoration" class="form-control" required>
                </div>
                <div class="mb-3 text-end">
                    <button type="submit" class="btn btn-success" name="formconnect">
                        <i class="bi bi-save"></i> Enregistrer
                    </button>
                </div>
                <?php if (!empty($erreur)) : ?>
                    <div class="alert alert-danger"><?= $erreur ?></div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>


</body>
</html>
