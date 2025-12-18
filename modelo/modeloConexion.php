<?php
class claseMantenimiento{
    public $servidor;
    public $usuario;
    public $clave;
    public $base;
    public $conexion;

    function __construct($h='localhost',$u='root',$p='',$b='dondepatty'){
        $this->servidor=$h;
        $this->usuario=$u;
        $this->clave=$p;
        $this->base=$b;
    }

    function conectar(){
       $this->conexion = new mysqli($this->servidor, $this->usuario, $this->clave, $this->base, 3307);
        if ($this->conexion->connect_error) {
            die("Error de conexión: " . $this->conexion->connect_error);
        }
        return $this->conexion;
    }

    function escapar($dato) {
        return $this->conexion->real_escape_string($dato);
    }

    function consultar($sql) {
        $resultado = $this->conexion->query($sql); // Ejecuta el query
        $datos = [];
        while ($row = $resultado->fetch_assoc()) {
            $datos[] = $row;
        }
        return $datos; // Devuelve el array
    }

    function ejecutar($var2_consultaSql){
        #insertar, actualizar, borrar
        return $this->conexion->query($var2_consultaSql);
    }

     public function ultimoId() {
        return $this->conexion->insert_id; // mysqli::$insert_id [web:239]
    }

    
}
?>
