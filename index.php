<?php

// Point d'entree de l'application

require 'model/product.model.php';
require 'model/client.model.php';
require 'model/commande.model.php';

require 'utile/Saisie.php';
require 'utile/Validator.php';
require 'utile/ReferenceGenerator.php';

require 'view/ErrorView.php';
require 'view/ProductView.php';
require 'view/ClientView.php';

require 'service/ProductService.php';
require 'service/ClientService.php';

require 'controller/ProductController.php';
require 'controller/ClientController.php';

// Increment 1 : produits
// ajouterProduitAction($products);
// archiverProduitAction($products, $productsArchived);
// listerProduitsAction($products);
// listerProduitsArchivesAction($productsArchived);

// Increment 2 : clients
ajouterClientAction($clients);
// listerClientsSansCommandeAction($clients, $commandes);
