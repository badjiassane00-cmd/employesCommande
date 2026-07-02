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

function getProductByLibele(array $products, string $value): int
{
    foreach ($products as $index => $product) {
        if ($product["libele"] == $value) {
            return $index;
        }
    }
    return -1;
}

function archiverProduit(array &$products, array &$productsArchived): void
{
    $value = saisie("Veuillez renseigner le libellé \n");
    $indexArchived = getProductByLibele($products, $value);

    if ($indexArchived !== -1) {
        $productArchived = supprimerProduit($indexArchived, $products);
        $productsArchived[] = $productArchived;
    } else {
        echo "Produit non trouvé\n";
    }
}


