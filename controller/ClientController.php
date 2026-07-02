<?php



function ajouterClientAction(array &$clients): void
{
    saveClient($clients);
    afficherListeClients($clients);
}

function listerClientsSansCommandeAction(array $clients, array $commandes): void
{
    $clientsSansCommande = getClientsSansCommande($clients, $commandes);
    afficherListeClients($clientsSansCommande);
}
