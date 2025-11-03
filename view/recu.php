<?php
require('fpdf/fpdf.php');
require_once '../bdd/connexion.php';

$id_paiement = $_GET['id'] ?? 0;

if (!$id_paiement) {
    die("ID de paiement manquant.");
}

$sql = "SELECT p.*, a.nom, a.postnom, a.prenom FROM paiements_primes p 
        JOIN personnels a ON a.matricule = p.matricule 
        WHERE p.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_paiement]);
$data = $stmt->fetch();

if (!$data) {
    die("Paiement non trouvé.");
}

class PDF extends FPDF
{
    function Header()
    {
        // Logo (met ton chemin/logo ici)
        if (file_exists('logo.png')) {
            $this->Image('logo.png', 10, 6, 25);
        }

        // Titre
        $this->SetFont('Arial', 'B', 15);
        $this->Cell(0, 10, utf8_decode('Bulletin de Perception de Prime'), 0, 1, 'C');
        $this->Ln(5);
    }

    function Footer()
    {
        $this->SetY(-35);
        $this->SetFont('Arial', '', 11);
        $this->Cell(0, 10, utf8_decode("Signature de l'agent : ___________________________"), 0, 1, 'L');
        $this->Ln(5);
        $this->Cell(0, 10, utf8_decode("Fait à Kinshasa, le ") . date('d/m/Y'), 0, 1, 'L');
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

// Numéro automatique
$num_piece = "PRM-" . str_pad($data['id'], 5, "0", STR_PAD_LEFT);
$pdf->SetTextColor(0);
$pdf->Cell(0, 10, utf8_decode("N° Pièce : ") . $num_piece, 0, 1);
$pdf->Ln(3);

// Tableau avec infos agent + prime
$pdf->SetFillColor(200, 220, 255);
$pdf->SetTextColor(0);
$pdf->SetDrawColor(100, 100, 100);
$pdf->SetLineWidth(0.3);
$pdf->SetFont('Arial', 'B', 12);

// En-têtes
$pdf->Cell(60, 10, utf8_decode('Information'), 1, 0, 'C', true);
$pdf->Cell(130, 10, utf8_decode('Détail'), 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 11);

// Contenu
$rows = [
    "Nom de l'agent" => strtoupper($data['nom'] . ' ' . $data['postnom'] . ' ' . $data['prenom']),
    "Matricule" => $data['matricule'],
    "Grade/Fonction" => $data['grade'],
    "Ancienneté" => $data['anciennete'] . ' ans',
    "Type de prime" => $data['type_prime'],
    "Montant versé" => number_format($data['montant_verse'], 2, ',', ' ') . ' FC',
    "Statut" => $data['statut_paiement'],
    "Date de paiement" => date("d/m/Y", strtotime($data['date_paiement']))
];

foreach ($rows as $label => $value) {
    $pdf->Cell(60, 10, utf8_decode($label), 1, 0);
    $pdf->Cell(130, 10, utf8_decode($value), 1, 1);
}

$pdf->Output('I', "Bulletin_Prime_" . $data['matricule'] . ".pdf");
