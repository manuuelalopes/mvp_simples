<?php
require_once __DIR__ . '/../models/UsuarioModel.php';

class UsuarioContoller{
    public function index(){
        $usuariomodel = new $UsuarioModel();
        $usuarios = $usuariomodel->listarTodos();

        require_once __DIR__. '/../views/usuarios/index.php';
    }
}