<?php

use App\Controllers\HomeController;
use App\Controllers\EntrainementController;
use App\Controllers\PingVrController;
use App\Controllers\UserController;
use App\Controllers\AdminController;

// si le param url est présent on prend sa valeur, sinon on donne la valeur home
$url = $_GET['url'] ?? 'home';

// je transforme $url en un tableau à l'aide de explode()
$arrayUrl = explode('/', $url);

// je récupère la page demandée index 0
$page = $arrayUrl[0];

switch ($page) {

    case 'home':
        $obj = new HomeController();
        $obj->index();
        break;

    case 'entrainement':
        $obj = new EntrainementController();
        $obj->index();
        break;

    case 'ping_vr':
        $obj = new PingVrController();
        $obj->index();
        break;

    case 'register':
        $obj = new UserController();
        $obj->register();
        break;

    case 'login':
        $obj = new UserController();
        $obj->login();
        break;

    case 'logout':
        $obj = new UserController();
        $obj->logout();
        break;

    case 'profil':
        $obj = new UserController();
        $obj->profil();
        break;

    case 'admin_edit_rubrique':
        $obj = new AdminController();
        $obj->editRubrique();
        break;

    case 'admin_rubriques':
        $obj = new AdminController();
        $obj->rubriques();
        break;

    case 'admin_rubrique_create':
        $obj = new AdminController();
        $obj->createRubrique();
        break;

    case 'admin_rubrique_toggle':
        $obj = new AdminController();
        $obj->toggleRubrique();
        break;

    case 'admin_media':
        $obj = new AdminController();
        $obj->media();
        break;

    case 'admin_media_delete':
        $obj = new AdminController();
        $obj->deleteMedia();
        break;

    case 'admin_rubrique_media':
        $obj = new AdminController();
        $obj->rubriqueMedia();
        break;

    case 'admin_rubrique_media_delete':
        $obj = new AdminController();
        $obj->deleteRubriqueMedia();
        break;

    default:
        // page inconnue → 404 (ou home)
        $obj = new HomeController();
        $obj->index();
        break;
}
