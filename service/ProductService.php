<?php


function saveProduct(array &$products): void
{
    do {
        $errors = [];
        $libelle = saisie("Entrez le libellé: ");
        required($libelle, $errors, "Le libellé est obligatoire", "libele");
        unique($products, $libelle, $errors, "Ce libellé existe déjà", "libele");

        $prix = (int) saisie("Entrez le prix: ");
        positive($prix, $errors, "Le prix doit être positif", "prix");

        $quantite = (int) saisie("Entrez la quantité: ");
        positive($quantite, $errors, "La quantité doit être positive", "quantite");

        showError($errors);
    } while (count($errors) != 0);

    $newProduct = [
        "ref" => genererReference($products),
        "libele" => $libelle,
        "prix" => $prix,
        "quantite" => $quantite,
    ];
    $products[] = $newProduct;
}



