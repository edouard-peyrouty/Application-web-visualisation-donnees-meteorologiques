<?php

use App\Lib\MotDePasse;
use App\Lib\PhotoProfil;
use App\Model\DataObject\Compte\Compte;
use App\Model\StaticRepository\CompteRepository;

require_once __DIR__.'/../../Lib/Psr4AutoloaderClass.php';

// instantiate the loader
$loader = new App\Lib\Psr4AutoloaderClass();
// register the base directories for the namespace prefix
$loader->addNamespace('App', __DIR__ . '/../../../src');
// register the autoloader
$loader->register();

(new CompteRepository)->insert(new Compte("admin", MotDePasse::hacher("a"), PhotoProfil::generer_couleur(), true, false));

echo "Compte admin ajouté !";