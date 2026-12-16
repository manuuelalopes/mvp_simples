<?php
class UsuarioModel{
    public function listarTodos(){
        return[
            ['id'=> 1,'nome' => 'jorge carneiro', 'email'=> 'jorgecarneiro@gmail.com'],
            ['id'=> 2,'nome' => 'mc carlin', 'email'=> 'foconasestrelas@gmail.com'],
            ['id'=> 3,'nome' => 'plati', 'email'=> 'jorgecarneiro@gmail.com'],
            ['id'=> 4,'nome' => 'jorge carneiro', 'email'=> 'jorgecarneiro@gmail.com'],  
        ];
    }
}