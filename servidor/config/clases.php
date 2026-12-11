<?php

require_once __DIR__ . '/conexion.php';

abstract class Persona{
    
    protected $nombre,$apellido,$email,$celular,$dni;

    #region Getters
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
    #endregion
    #region Setters
    public function setNombre($nombre){
        $this->nombre = $nombre;
    }
    public function setApellido($apellido){
        $this->apellido = $apellido;
    }
    public function setCelular($celular){
        $this->celular = $celular;
    }
    public function setEmail($email){
        $this->email = $email;
    }
    public function setDni($dni){
        $this->dni = $dni;
    }
    #endregion

    }
class Cliente extends Persona{
    private $id;

    public function __construct($id,$nombre,$apellido,$email,$celular,$dni){
        $this->id=$id;
        $this->nombre=$nombre;
        $this->apellido=$apellido;
        $this->email=$email;
        $this->celular=$celular;
        $this->dni=$dni;
    }

}

class Usuario extends Persona{
    
    private $id, $usuario, $rol, $direccion, $localidad, $fecha_alta;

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

    public function getRol(){
        return $this->rol;
    }

    public function getUsuario(){
        return $this->usuario;
    }

    public function setUsuario($usuario){
        $this->usuario = $usuario;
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
