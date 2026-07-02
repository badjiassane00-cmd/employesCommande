<?php



function ajouterClientAction(array &$clients): void
{
    saveClient($clients);
    afficherListeClients($clients);
}

