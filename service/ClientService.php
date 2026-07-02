<?php


function saveClient(array &$clients): void
{
    do {
        $errors = [];
        $nom = saisie("Entrer votre nom: ");
        required($nom, $errors, "Le nom est obligatoire", "nom");

        $telephone = saisie("Entrer le telephone: ");
        required($telephone, $errors, "Le telephone est obligatoire", "tel");
        unique($clients, $telephone, $errors, "Le telephone existe déjà", "tel");

        $adresse = saisie("Entrer votre adresse: ");
        showError($errors);
    } while (count($errors) != 0);

    $newClient = [
        'nomPrenom' => $nom,
        'tel' => $telephone,
        'address' => $adresse,
    ];

    $clients[] = $newClient;
}

function getClientsSansCommande(array $clients, array $commandes): array
{
    $clientsAvecCommande = array_unique(array_column($commandes, 'client'));
    $clientsSansCommande = [];

    foreach ($clients as $index => $client) {
        if (!in_array($index, $clientsAvecCommande)) {
            $clientsSansCommande[] = $client;
        }
    }

    return $clientsSansCommande;
}
