<?php



function afficherListeProduits(array $products): void
{
    if (empty($products)) {
        echo "Aucun produit a afficher\n";
        return;
    }
    foreach ($products as $product) {
        echo "Ref: {$product["ref"]} - Libellé: {$product["libele"]} - Prix: {$product["prix"]} - Quantité: {$product["quantite"]}\n";
    }
}
