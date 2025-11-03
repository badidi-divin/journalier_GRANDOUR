<?php
session_start();
require_once '../bdd/connexion.php';

$erreur = null;
$message = null;

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID du salaire invalide.");
}

$id_salaire = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM salaire WHERE id = ?");
$stmt->execute([$id_salaire]);
$salaire = $stmt->fetch();

if (!$salaire) {
    die("Salaire introuvable.");
}

if (isset($_POST['modifierSalaire'])) {
    $absence = floatval($_POST['absence']);
    $ipr = floatval($_POST['ipr']);

    $salbase = floatval($salaire['salbase']);
    $transport = floatval($salaire['transport']);
    $anciennete = intval($salaire['anciennete']);
    $prime = ($anciennete >= 5) ? 50 : 0;
    $salnet = ($salbase + $transport - $absence - $ipr) + $prime;

    $update = $pdo->prepare("UPDATE salaire SET absence = ?, ipr = ?, prime = ?, salnet = ? WHERE id = ?");
    $update->execute([$absence, $ipr, $prime, $salnet, $id_salaire]);

    // Recharger les nouvelles valeurs
    $stmt = $pdo->prepare("SELECT * FROM salaire WHERE id = ?");
    $stmt->execute([$id_salaire]);
    $salaire = $stmt->fetch();

    $message = "Le salaire a été modifié avec succès.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Salaire - DTC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
	<style>
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            height: 100vh;
            background-color: #002147; /* Bleu foncé */
            padding: 20px;
        }

        .sidebar .nav-link {
            color: white;
            margin: 10px 0;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background-color: #c8102e; /* Rouge DTC */
            border-radius: 10px;
        }

        .sidebar .bi {
            margin-right: 8px;
        }

        .content {
            margin-left: 250px;
            padding: 30px;
        }

        .header-title {
            font-size: 1.8rem;
            font-weight: bold;
            color: #002147;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .card-header {
            background-color: #c8102e;
            color: white;
            font-weight: bold;
            border-radius: 12px 12px 0 0;
        }

        .table th {
            background-color: #e9ecef;
        }

        .btn-icon i {
            margin-right: 5px;
        }

        .logout-btn {
            position: absolute;
            bottom: 20px;
            left: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .content {
                margin: 0;
            }
        }
    </style>
</head>
<body>


    <!-- Sidebar -->
    <?php
        include 'menu.php';
    ?>

<div class="container-fluid col-xd-12 col-md-6 col-md-offset-3">
	
    <div class="card">
        <div class="card-header">
            Modifier le salaire de l’agent : <?= htmlspecialchars($salaire['matricule']) ?>
        </div>
        <div class="card-body">
            <?php if ($message): ?>
                <div class="alert alert-success"><?= $message ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="mb-3">
                    <label class="form-label">Matricule</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($salaire['matricule']) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label for="absence" class="form-label">Absence non justifiée ($)</label>
                    <input type="number" step="0.01" name="absence" id="absence" class="form-control" value="<?= htmlspecialchars($salaire['absence']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="ipr" class="form-label">IPR ($)</label>
                    <input type="number" step="0.01" name="ipr" id="ipr" class="form-control" value="<?= htmlspecialchars($salaire['ipr']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Salaire de base ($)</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($salaire['salbase']) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Transport ($)</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($salaire['transport']) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prime d’ancienneté ($)</label>
                    <input type="text" class="form-control" value="<?= ($salaire['anciennete'] >= 5 ? "50" : "0") ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Salaire net recalculé ($)</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($salaire['salnet']) ?>" disabled>
                </div>

                <div class="text-end">
                    <button type="submit" name="modifierSalaire" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Enregistrer les modifications
                    </button>
                </div>
            </form>

            <?php if ($erreur): ?>
                <div class="alert alert-danger mt-3"><?= $erreur ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
