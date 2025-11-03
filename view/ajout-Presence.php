<?php
	session_start();
	require_once '../bdd/connexion.php';
	require_once '../model/ajout-presence.php';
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
            Ajout Presence
        </div>
        <div class="card-body">
            <form method="post" action="" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Journalier</label>
					 <select name="code_journalier" class="form-select" required>
                            <option value="">----Selectionner un Journalier----</option>
                            <?php
                                $ps = $pdo->prepare("SELECT * FROM personnels");
                                $ps->execute();
                                while ($s = $ps->fetch(PDO::FETCH_OBJ)) { ?>
                                    <option value="<?= $s->matricule; ?>"><?= $s->matricule."-".$s->nom."-".$s->postnom."-".$s->prenom; ?></option>
                               <?php }
                            ?>
                        </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Semaine du ... Au </label>
					 <select name="id_semaine" class="form-select" required>
                            <option value="">----Selectionner la semaine----</option>
                            <?php
                                $ps = $pdo->prepare("SELECT * FROM semaine");
                                $ps->execute();
                                while ($s = $ps->fetch(PDO::FETCH_OBJ)) { ?>
                                    <option value="<?= $s->id_semaine; ?>"><?= "Du ".$s->date_debut." Au ".$s->date_fin; ?></option>
                               <?php }
                            ?>
                        </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jour</label>
					 <select name="id_jour" class="form-select" required>
                            <option value="">----Selectionner le jour de la semaine----</option>
                            <?php
                                $ps = $pdo->prepare("SELECT * FROM jour");
                                $ps->execute();
                                while ($s = $ps->fetch(PDO::FETCH_OBJ)) { ?>
                                    <option value="<?= $s->id_jour; ?>"><?= $s->nom_jour; ?></option>
                               <?php }
                            ?>
                        </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Service</label>
					 <select name="id_service" class="form-select" required>
                            <option value="">----Selectionner le service  ----</option>
                            <?php
                                $ps = $pdo->prepare("SELECT * FROM service");
                                $ps->execute();
                                while ($s = $ps->fetch(PDO::FETCH_OBJ)) { ?>
                                    <option value="<?= $s->id; ?>"><?= $s->nom_service; ?></option>
                               <?php }
                            ?>
                        </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Statut</label>
                    <select name="statut" id="" class="form-control" name="date_embauche">
                        <option value="">---Sélectionner le statut----</option>
                        <option value="Present">Present</option>
                        <option value="Absent">Absent</option>
                    
                    </select>
                </div>
                 <div class="mb-3">
                    <label class="form-label">Montant Journalier(FC)</label>
                    <input type="text" class="form-control" value="9500" name="montant">
                </div>
                <div class="mb-3">
                    <label class="form-label">Observation</label>
                    <textarea name="observation" class="form-control" id="" cols="30" rows="10"></textarea>
                </div>
               
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary" name="formconnect">
                        <i class="bi bi-save"></i> Enregistrer
                    </button>
                </div>
                <?php if (isset($erreur)): ?>
                    <div class="form-error"><?= $erreur ?></div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

</body>
</html>
