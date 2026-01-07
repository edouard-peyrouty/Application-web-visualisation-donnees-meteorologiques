<?php

require_once __DIR__.'/../src/Lib/Psr4AutoloaderClass.php';

use App\Controller\GenericController;
use App\Lib\MessageFlash;

// instantiate the loader
$loader = new App\Lib\Psr4AutoloaderClass();
// register the base directories for the namespace prefix
$loader->addNamespace('App', __DIR__ . '/../src');
// register the autoloader
$loader->register();

// On récupère le controlleur passé dans l'URL
$controller = $_GET["controller"] ?? "compte";

//on appelle le bon controlleur
$controllerClassName = "App\Controller\Controller".ucfirst($controller);
if(class_exists($controllerClassName)) {    
    // On recupère l'action passée dans l'URL
    $action = $_GET['action'] ?? "accueil"; 
    // On vérifie que l'action est valide
    if (in_array($action, get_class_methods($controllerClassName))) { 
        // Appel de la méthode statique $action du controlleur $controllerClassName
        $controllerClassName::$action();
        exit();
    } else {
        MessageFlash::ajouter("warning", "action inconnue : $action, $controllerClassName");
    }
} else {
    MessageFlash::ajouter("warning", "controlleur inconnu");
}
GenericController::rediriger();