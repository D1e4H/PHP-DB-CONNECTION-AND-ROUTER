<?php
require_once "../app/controller/HomeController.php";

use lib\Route;
use app\controller\HomeController;

Route::GET('/', [HomeController::class, "index"]);

Route::GET('nosotros', [HomeController::class, "about"]);


Route::GET('/cursos/:slug', function($slug)
{
    echo 'El curso es: '. $slug.".";
}
);

Route::dispatch();


