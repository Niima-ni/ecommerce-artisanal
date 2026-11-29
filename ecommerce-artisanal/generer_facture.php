<?php
require __DIR__.'/vendor/tecnickcom/tcpdf/tcpdf.php';
require_once 'config.php';
verifier_connexion();

// 1. Récupérer la commande
$commande_id = intval($_GET['id']);
$stmt = $dbh->prepare("SELECT c.*, cl.nom, cl.prenom FROM commandes c JOIN clients cl ON c.client_id = cl.id WHERE c.id = ?");
$stmt->execute([$commande_id]);
$commande = $stmt->fetch();

// 2. Config PDF
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetTitle('Facture #'.$commande_id);
$pdf->AddPage();

// 3. En-tête
$pdf->SetFont('helvetica', 'B', 20);
$pdf->Cell(0, 10, 'Facture #'.$commande_id, 0, 1, 'C');
$pdf->Ln(10);

// 4. Info client
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 10, 'Client: '.$commande['prenom'].' '.$commande['nom'], 0, 1);

$pdf->Cell(0, 10, 'Date: '.date('d/m/Y', strtotime($commande['date_commande'])), 0, 1);
$pdf->Ln(15);

// 5. Produits
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(100, 10, 'Produit', 1, 0, 'C');
$pdf->Cell(30, 10, 'Quantité', 1, 0, 'C');
$pdf->Cell(30, 10, 'Prix', 1, 0, 'C');
$pdf->Cell(30, 10, 'Total', 1, 1, 'C');

$pdf->SetFont('helvetica', '', 10);
$total = 0;
$stmt = $dbh->prepare("SELECT p.nom, dc.quantite, dc.prix_unitaire FROM details_commande dc JOIN produits p ON dc.produit_id = p.id WHERE dc.commande_id = ?");
$stmt->execute([$commande_id]);

while ($produit = $stmt->fetch()) {
    $total_ligne = $produit['quantite'] * $produit['prix_unitaire'];
    $total += $total_ligne;
    
    $pdf->Cell(100, 10, $produit['nom'], 1);
    $pdf->Cell(30, 10, $produit['quantite'], 1, 0, 'C');
    $pdf->Cell(30, 10, number_format($produit['prix_unitaire'], 2).' MAD', 1, 0, 'R');
    $pdf->Cell(30, 10, number_format($total_ligne, 2).' MAD', 1, 1, 'R');
}

// 6. Total
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(160, 10, 'TOTAL:', 1, 0, 'R');
$pdf->Cell(30, 10, number_format($total, 2).' MAD', 1, 1, 'R');

// 7. Génération
$pdf->Output('facture_'.$commande_id.'.pdf', 'D'); // 'D' pour téléchargement
?>