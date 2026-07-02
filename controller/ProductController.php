<?php



function ajouterProduitAction(array &$products): void
{
    saveProduct($products);
    afficherListeProduits($products);
}


