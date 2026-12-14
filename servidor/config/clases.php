<?php

class Usuario{
    
    private $id, $usuario, $rol, $direccion, $localidad, $fecha_alta;
    public $nombre, $apellido, $email, $celular, $dni;

    public function __construct($id,$nombre,$apellido,$email,$celular,$dni,$usuario,$rol,$direccion,$localidad,$fecha_alta=null){
        $this->id = $id;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->email = $email;
        $this->celular = $celular;
        $this->dni = $dni;
        $this->usuario = $usuario;
        $this->rol = $rol;
        $this->direccion = $direccion;
        $this->localidad = $localidad;
        $this->fecha_alta = $fecha_alta;
    }

    #region GETTERS

    public function getId(){
        return $this->id;
    }

    public function getNombre(){
        return $this->nombre;
    }

    public function getApellido(){
        return $this->apellido;
    }

    public function getEmail(){
        return $this->email;
    }

    public function getCelular(){
        return $this->celular;
    }

    public function getDni(){
        return $this->dni;
    }

    public function getRol(){
        return $this->rol;
    }

    public function getUsuario(){
        return $this->usuario;
    }

    public function setUsuario($usuario){
        $this->usuario = $usuario;
    }

    public function setNombre($nombre){
        $this->nombre = $nombre;
    }

    public function setApellido($apellido){
        $this->apellido = $apellido;
    }

    public function setEmail($email){
        $this->email = $email;
    }

    public function setCelular($celular){
        $this->celular = $celular;
    }

    public function setDni($dni){
        $this->dni = $dni;
    }

    public function getDireccion(){
        return $this->direccion;
    }

    public function getLocalidad(){
        return $this->localidad;
    }

    public function getFechaAlta(){
        return $this->fecha_alta;
    }

    public function setDireccion($direccion){
        $this->direccion = $direccion;
    }

    #endregion
    
    public function isAdmin(){
        return $this->rol == "Administrador";
    }



}
?>
