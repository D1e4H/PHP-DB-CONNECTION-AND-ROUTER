<?php
namespace app\models;
require_once __DIR__ . '/Model.php';
use app\models\Model;

class Contact extends Model{
    
    // Definir la tabla asociada al modelo
    protected $table  = 'contact';
    
}