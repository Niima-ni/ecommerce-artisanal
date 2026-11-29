$stats = $dbh->query("
    SELECT f.nom, COUNT(p.id) as nb_produits, SUM(p.quantite) as stock_total
    FROM fournisseurs f
    LEFT JOIN produits p ON f.id = p.fournisseur_id
    GROUP BY f.id
")->fetchAll();