<?php
namespace app\controller;
require_once __DIR__ . '/../models/Contact.php';

use app\models\Contact;
use  app\controller\MasterController;

class HomeController extends MasterController{

    public function index()
    {
        $contactModel = new Contact();

        $contactModel ->delete(3);
    
        return 'Eliminado correctamente';
        

        
        return $this->view('home', [
            'title' => 'Home',
            'description' => 'Esta es la pagina home'
        ]);
    }

}