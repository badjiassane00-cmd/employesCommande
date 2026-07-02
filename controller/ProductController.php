<?php



function ajouterProduitAction(array &$products): void
{
    saveProduct($products);
    afficherListeProduits($products);
}



function archiverProduitAction(array &$products, array &$productsArchived): void
{
    archiverProduit($products, $productsArchived);
}

function listerProduitsAction(array $products): void
{
    afficherListeProduits($products);
}

function listerProduitsArchivesAction(array $productsArchived): void
{
    afficherListeProduits($productsArchived);
}