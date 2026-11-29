<?php
require __DIR__.'/vendor/tecnickcom/tcpdf/tcpdf.php';
require_once 'config.php';
verifier_connexion();

// Récupérer les produits
$produits = $dbh->query("
    SELECT p.nom, c.nom as categorie, p.quantite, p.prix_unitaire, p.date_fabrication
    FROM produits p
    LEFT JOIN categories c ON p.categorie_id = c.id
    ORDER BY p.quantite ASC
")->fetchAll();

// Créer le PDF
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetTitle('Export Stock');
$pdf->AddPage();

// Titre
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, "Inventaire du Stock - Médin'Art", 0, 1, 'C');
$pdf->Ln(10);

// En-têtes
$pdf->SetFont('helvetica', 'B', 11);
$pdf->SetFillColor(108, 99, 255); // violet
$pdf->SetTextColor(255);
$pdf->Cell(50, 10, 'Produit', 1, 0, 'C', 1);
$pdf->Cell(40, 10, 'Catégorie', 1, 0, 'C', 1);
$pdf->Cell(25, 10, 'Stock', 1, 0, 'C', 1);
$pdf->Cell(30, 10, 'Prix (MAD)', 1, 0, 'C', 1);
$pdf->Cell(45, 10, 'Date fabrication', 1, 1, 'C', 1);

// Données
$pdf->SetFont('helvetica', '', 10);
$pdf->SetTextColor(0);

foreach ($produits as $p) {
    $isLow = $p['quantite'] <= 5;
    if ($isLow) $pdf->SetFillColor(255, 243, 205); // jaune clair

    $date_fabrication = $p['date_fabrication'] ? date('d/m/Y', strtotime($p['date_fabrication'])) : 'Non précisée';

    $pdf->Cell(50, 10, $p['nom'], 1, 0, 'L', $isLow);
    $pdf->Cell(40, 10, $p['categorie'] ?? 'Non catégorisé', 1, 0, 'L', $isLow);
    $pdf->Cell(25, 10, $p['quantite'], 1, 0, 'C', $isLow);
    $pdf->Cell(30, 10, number_format($p['prix_unitaire'], 2, ',', ' '), 1, 0, 'R', $isLow);
    $pdf->Cell(45, 10, $date_fabrication, 1, 1, 'C', $isLow);
}


// Télécharger
$pdf->Output('export-stock_'.date('d-m-Y').'.pdf', 'D');
?>
