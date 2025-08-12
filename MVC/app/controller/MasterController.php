<?php
namespace app\controller;
class MasterController{
     
    public function view($route, $data = []){

        $route = str_replace(".", "/", $route);

        //Destructurar array
        extract($data);


        if(file_exists("../resources/views/{$route}.php")){
        
            ob_start();
            
            include "../resources/views/{$route}.php";
            
            $content = ob_get_clean();
            return $content; 
        }else
        {
            return "El archivo no existe";
        }


    }


}