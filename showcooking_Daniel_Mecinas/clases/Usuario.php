<?php
class Usuario {
    protected $id_usuario;
    protected $username;
    protected $contrasena;
    protected $email;
    protected $id_rol;

    public function __construct($id_usuario, $username, $contrasena, $email, $id_rol) {
        $this->id_usuario = $id_usuario;
        $this->username = $username;
        $this->contrasena = $contrasena;
        $this->email = $email;
        $this->id_rol = $id_rol;
    }

    public function getIdUsuario() { return $this->id_usuario; }
    public function getUsername() { return $this->username; }
    public function getEmail() { return $this->email; }
    public function getIdRol() { return $this->id_rol; }
}
?>
