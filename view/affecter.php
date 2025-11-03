<?php
include '../bdd/connexion.php'; // connexion PDO à la base de données

// 1. Récupérer tous les étudiants non encore affectés
$etudiants = $pdo->query("
    SELECT * FROM personnels 
    WHERE id NOT IN (SELECT code_etudiant FROM affectation)
    ORDER BY date_embauche ASC, fonction ASC
")->fetchAll(PDO::FETCH_ASSOC);

// 2. Récupérer les salles ordonnées
$salles = $pdo->query("SELECT * FROM categories_agents ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

$currentSalleIndex = 0;
$salleCapaciteMax = 50;

// Compteur d'étudiants par salle
$salleCount = [];

foreach ($salles as $salle) {
    $salleCount[$salle['id']] = 0;
}

foreach ($etudiants as $etudiant) {
    // Trouver la salle disponible
    while ($currentSalleIndex < count($salles)) {
        $currentSalleId = $salles[$currentSalleIndex]['id'];

        if ($salleCount[$currentSalleId] < $salleCapaciteMax) {
            // Affecter l'étudiant
            $stmt = $pdo->prepare("INSERT INTO affectation (code_etudiant, id_salle) VALUES (?, ?)");
            $stmt->execute([$etudiant['id'], $currentSalleId]);

            $salleCount[$currentSalleId]++;
            break; // Passer à l’étudiant suivant
        } else {
            $currentSalleIndex++; // Passer à la salle suivante
        }
    }
}
?>
<script>
    alert("Affectation terminée.")
    window.open('prime.php','_self')
</script>
