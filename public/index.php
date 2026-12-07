<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../env.php';

use Utils\Utils;

use View\View;
use View\ViewHeader;
use View\ViewFooter;
use View\ViewHome;
use View\ViewHomeNoSQL;
use Mode\Model;
use Model\ModelFile;
use Model\ModelFileNoSQL;
use Controller\Controller;
use Controller\ControllerHome;
use Controller\ControllerHomeNoSQL;

//On récupère le "path" de l'URL demandé par l'utilisateur
$url = parse_url($_SERVER['REQUEST_URI']);
$path = isset($url['path']) ? $url['path'] : '/';

//On appelle le contrôleur lié à la route demandée
switch ($path) {
    case '/':
        $controller = new ControllerHome(
            new ModelFile(Utils::connect()),
            new ViewHome("Accueil", "./assets/styles/home.css", "./assets/scripts/home.js")
            );  
        $controller->render();
        break;
    case '/search':
        $controller = new ControllerHome(new ModelFile(Utils::connect()),new ViewHome("Accueil", "./assets/styles/home.css", "./assets/scripts/home.js"));  
        $controller->searchFile();
        break;
    case '/nosql':
        $controller = new ControllerHomeNoSQL(new ModelFileNoSQL(Utils::connectNoSQL()),new ViewHomeNoSQL("Accueil NoSQL", "./assets/styles/home.css", ""));
        $controller->render();
        break;
}