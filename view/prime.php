<?php 
session_start(); 
include '../bdd/connexion.php'; 

// Requête pour récupérer tous les paiements de prime
if (isset($_GET['mot1'])) {
    $id=$_GET['mot1'];
    $sql = "SELECT * FROM affectation  WHERE code_etudiant LIKE  '%$id%' ORDER BY date_affectation DESC";
}else{
    $sql = "SELECT * FROM affectation ORDER BY date_affectation DESC";
}

$resultat = $pdo->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des paiements de primes</title>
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
    <?php include 'menu.php'; ?>

      <div class="main-content">
        <h3 class="mb-4">Affectations Salles</h3>

        <div class="card mb-4">
            <div class="card-header">Recherche & Actions</div>
            <div class="card-body">
                <form method="get" class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="mot1" class="form-control" placeholder="Etudiant..." value="<?php 
                        if (isset($_GET['mot1'])) {
                            echo $_GET['mot1'];
                        }
                        ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-success btn-icon"><i class="bi bi-search"></i> Rechercher</button>
                    </div>
              
                    <div class="col-auto">
                        <a href="imprimer-prime.php" class="btn btn-danger btn-icon"><i class="bi bi-printer"></i> Imprimer</a>
                    </div>
                     <div class="col-auto">
                        <a href="affecter.php" class="btn btn-success btn-icon">Affectation</a>
                        <a onclick="return confirm('Etes-vous sûr??,')" href="supprimer.php" class="btn btn-danger">Supprimer</a>
                    </div>
                   
                </form>
            </div>
        </div>
        <!-- Tableau -->
        <div class="card">
            <div class="card-header">Affectation des Etudiants</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Etudiant</th>
                            <th>Salles</th>
                            <th>Date Affectation</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultat && $resultat->rowCount() > 0): ?>
                            <?php $i = 1; while ($row = $resultat->fetch(PDO::FETCH_ASSOC)) : ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    
                                    <td><?php
                                    $code=$row['code_etudiant'];
                                        $sql="SELECT * FROM personnels WHERE id='$code'";
                                        $req=$pdo->query($sql);
                                        $info=$req->fetch();
                                    echo "ID: ".$info['id']."- Identité: ".$info['nom']." ".$info['postnom']." ".$info['prenom']."- Promotion: ".$info['date_embauche']."- Option: ".$info['fonction']; ?></td>
                                    <td><?php
                                     $code2=$row['id_salle'];
                                        $sql2="SELECT * FROM categories_agents WHERE id='$code2'";
                                        $req2=$pdo->query($sql2);
                                        $info2=$req2->fetch();
                                    echo $info2['designation']; ?></td>
                                    <td><?= htmlspecialchars($row['date_affectation']) ?></td>
                                   
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">Aucune Affectation</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <script>
document.getElementById("btnAffecter").addEventListener("click", function() {
    fetch('affecter.php')
    .then(response => response.text())
    .then(data => alert(data));
});
</script>
        </div>
    </div>
</div>
</body>
</html>
