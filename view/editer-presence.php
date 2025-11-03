<?php
session_start();
require_once '../bdd/connexion.php';

// Récupération des infos de la présence à éditer
$requser = $pdo->prepare("SELECT * FROM presence WHERE id_presence = ?");
$requser->execute([$_GET['id']]);
$userinfo = $requser->fetch();

if (isset($_POST['formconnect'])) {
    $code_journalier = htmlspecialchars($_POST['code_journalier']);
    $id_semaine = htmlspecialchars($_POST['id_semaine']);
    $id_jour = htmlspecialchars($_POST['id_jour']);
    $statut = htmlspecialchars($_POST['statut']);
    $service = htmlspecialchars($_POST['service']);
    $observation = htmlspecialchars($_POST['observation']);

    // Mise à jour
    $ps = $pdo->prepare("UPDATE presence SET code_journalier = ?, id_semaine = ?, id_jour = ?, statut = ?, id_service = ?, observation = ? WHERE id_presence = ?");
    $params = [$code_journalier, $id_semaine, $id_jour, $statut, $service, $observation, $_GET['id']];
    $ps->execute($params);
    ?>
    <script>
        alert("Modification effectuée avec succès !");
        window.location.href = "presence.php";
    </script>
    <?php
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Éditer une présence</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h3 class="mb-4 text-danger">Édition d'une présence</h3>
    <div class="card">
        <div class="card-header bg-primary text-white">Modifier la présence</div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Journalier</label>
                    <select name="code_journalier" class="form-select" required>
                        <option value="">-- Sélectionner un journalier --</option>
                        <?php
                        $ps = $pdo->query("SELECT * FROM personnels");
                        while ($s = $ps->fetch(PDO::FETCH_OBJ)) {
                            $selected = $userinfo['code_journalier'] == $s->matricule ? 'selected' : '';
                            echo "<option value='$s->matricule' $selected>$s->matricule - $s->nom $s->postnom</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Semaine</label>
                    <select name="id_semaine" class="form-select" required>
                        <option value="">-- Sélectionner la semaine --</option>
                        <?php
                        $semaines = $pdo->query("SELECT * FROM semaine");
                        while ($s = $semaines->fetch(PDO::FETCH_OBJ)) {
                            $selected = $userinfo['id_semaine'] == $s->id_semaine ? 'selected' : '';
                            echo "<option value='$s->id_semaine' $selected>Du $s->date_debut au $s->date_fin</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jour</label>
                    <select name="id_jour" class="form-select" required>
                        <option value="">-- Sélectionner le jour --</option>
                        <?php
                        $jours = $pdo->query("SELECT * FROM jour");
                        while ($j = $jours->fetch(PDO::FETCH_OBJ)) {
                            $selected = $userinfo['id_jour'] == $j->id_jour ? 'selected' : '';
                            echo "<option value='$j->id_jour' $selected>$j->nom_jour</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select" required>
                        <option value="">-- Sélectionner le statut --</option>
                        <?php foreach (['Present', 'Absent', 'Retard'] as $status): ?>
                            <option value="<?= $status ?>" <?= $userinfo['statut'] == $status ? 'selected' : '' ?>>
                                <?= $status ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Service</label>
                    <select name="service" class="form-select" required>
                        <option value="">-- Sélectionner un service --</option>
                        <?php
                        $services = $pdo->query("SELECT * FROM service");
                        while ($srv = $services->fetch(PDO::FETCH_OBJ)) {
                            $selected = $userinfo['id_service'] == $srv->id ? 'selected' : '';
                            echo "<option value='$srv->id' $selected>$srv->nom_service</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Observation</label>
                    <textarea name="observation" class="form-control" rows="3"><?= htmlspecialchars($userinfo['observation']) ?></textarea>
                </div>
                <div class="text-end">
                    <button type="submit" name="formconnect" class="btn btn-success">
                        <i class="bi bi-save"></i> Enregistrer
                    </button>
                    <a href="presence.php" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
