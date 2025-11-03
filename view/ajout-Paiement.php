<?php
session_start();
include '../bdd/connexion.php';

// Traitement du formulaire
if (isset($_POST['save'])){

$matricule = $_POST['nom_agent'] ?? '';
$type_prime = $_POST['type_prime'] ?? '';

// Étape 1 : Récupérer les infos de l'agent
$sql = "SELECT * FROM personnels WHERE matricule = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$matricule]);
$agent = $stmt->fetch();

if (!$agent) {
    echo "Agent introuvable.";
    exit;
}

$grade = $agent['fonction'];
echo $grade;
$date_embauche = new DateTime($agent['date_embauche']);
$aujourdhui = new DateTime();
$anciennete = $date_embauche->diff($aujourdhui)->y;
echo $anciennete;

// Étape 2 : Trouver la ligne correspondante dans la grille_primes
$sql_grille = "SELECT * FROM grille_primes 
               WHERE type_prime = ? 
                 AND grade = ? 
                 AND ? BETWEEN anciennete_min AND anciennete_max";

$stmt_grille = $pdo->prepare($sql_grille);
$stmt_grille->execute([$type_prime, $grade, $anciennete]);
$grille = $stmt_grille->fetch();

if (!$grille) {
     "Aucune grille trouvée pour ces critères.";
    exit;
}

$montant_verse = $grille['montant_total'];

// Étape 3 : Insérer dans paiements_primes
$sql_insert = "INSERT INTO paiements_primes (matricule, type_prime, grade, anciennete, montant_verse, statut_paiement)
               VALUES (?, ?, ?, ?, ?, ?)";

$stmt_insert = $pdo->prepare($sql_insert);
$statut_paiement = 'Payé'; // ou 'Payé', selon ton système
$stmt_insert->execute([$matricule, $type_prime, $grade, $anciennete, $montant_verse, $statut_paiement]);
   header('Location: prime.php'); // Redirige vers la liste après insertion
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Paiement de Prime</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4 text-primary">Affectation Etudiant</h3>
    <form method="post" class="bg-white p-4 rounded shadow-sm">

        <div class="mb-3">
            <label for="nom_agent" class="form-label">Nom de l'Agent</label>
             <select name="nom_agent" class="form-control" required>
                    <option value="">-- Sélectionner un agent --</option>
                    <?php
                    $requete = "SELECT * FROM personnels";
                    $req = $pdo->query($requete);
                    while ($data = $req->fetch()) { ?>
                        <option value="<?php echo $data['matricule']; ?>"><?php echo $data['nom']." ".$data['postnom']." ". $data['prenom']; ?></option>
                    <?php }
                    ?>
                </select>
        </div>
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
        <button type="submit" class="btn btn-success" name="save">Enregistrer</button>
        <a href="prime.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>
</body>
</html>
