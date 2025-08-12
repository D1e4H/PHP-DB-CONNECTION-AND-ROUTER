<?php
namespace app\models;
use mysqli; // Importar la clase mysqli (funcion de PHP para manejar bases de datos MySQL)

class Model{
  // Constantes para la conexion a la base de datos
    protected $db_host = db_host;
    protected $db_user = db_user;
    protected $db_pass = db_pass;
    protected $db_name = db_name;
    protected $table; // Tabla asociada al modelo, se define en cada modelo que hereda de Model
    protected $connection; 
    protected $query;
    public function __construct()
    {
        $this-> connection();
    }

    public function connection(){

        $this->connection = new mysqli($this->db_host, $this->db_user, $this->db_pass, $this->db_name);

        if($this->connection->connect_error){
            die("Error de conexion: ". $this-> connection -> connect_error);
        }
    }

    public function query($sql){
        $this->query = $this->connection->query($sql);
        //Return para poder simplificar el codigo luego al llamar a los metodos  
        return $this;
    }

    public function first(){
        return $this->query->fetch_assoc();
    }
    
    public function get(){
        return $this->query->fetch_all();
    }

    public function find($id){
        $sql = "SELECT * FROM {$this->table} WHERE id = {$id}";
        return $this->query($sql)->first();
    }

    public function all(){
        $sql = "SELECT * FROM {$this->table}";
        return $this->query($sql)->get();
    }

    public function create($data){
       $columns = array_keys($data);
       $columns = implode(', ', $columns);
       $values = array_values($data);
       $values = "'" . implode("', '", $values) . "'";

       $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$values})";
       $this->query($sql);
       return $this->connection->insert_id; // Retorna el ID del ultimo  registro insertado
        //Insert into Contacts (name, email, phone) values ('','','')


    }

    public function update($id, $data){
        $fields = [];

        foreach ($data as $key => $value) {
            $fields[] = "{$key} = '{$value}'";
        }

        $fields = implode(', ', $fields);
        // UPDATE Contacts SET name, email, phone WHERE id = x'
        $sql = "UPDATE {$this->table} SET {$fields} WHERE id = {$id}";

        $this->query($sql);

        return $this->find($id); // Retorna el registro actualizado
    }

    public function delete($id){
        //DELETE FROM CONTACTS WHERE ID = X 

        $sql = "DELETE FROM {$this->table} WHERE id = {$id}";
        $this->query($sql);
    }
}   

