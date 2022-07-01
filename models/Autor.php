<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/conn.php');

class Usuario
{
    public $codigo;
    public $nome;

    public function __construct($codigo, $nome)
    {
        $this->codigo = $codigo;
        $this->nome = $nome;
    }

    public static function getFromCodigo($codigo) {
        $where = 'codigo = ?';
        $params = array($codigo);
        $usuario = (new Banco('autor'))
            ->select(where:$where, params:$params)
            ->fetch();
        if($usuario) {
            return new Usuario(
                $usuario['codigo'],
                $usuario['nome'],
            );
        }
        return null;
    }

    public static function getResumoGenero() {
        
    }

}
