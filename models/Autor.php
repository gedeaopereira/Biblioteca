<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/conn.php');

class Autor
{
    public $codigo;
    public $nome;

    public function __construct($codigo, $nome)
    {
        $this->codigo = $codigo;
        $this->nome = $nome;
    }

    
    public static function fetchAll()
    {
        $table = 'autor';
        $autores_array = (new Banco($table))->select()->fetchAll();
        $autores = array();
        foreach ($autores_array as $autor) {
            $autores[] = new Autor(
                $autor['codigo'],
                $autor['nome'],
            );
        }

        return $autores;
    }

    public static function getFromCodigo($codigo) {
        $where = 'codigo = ?';
        $params = array($codigo);
        $autor = (new Banco('autor'))
            ->select(where:$where, params:$params)
            ->fetch();
        if($autor) {
            return new autor(
                $autor['codigo'],
                $autor['nome'],
            );
        }
        return null;
    }

    public static function cadastrar($dados)
    {
        $table = 'autor';

        (new Banco($table))->insert($dados);
    }

    public static function alterar($dados)
    {
        $codigo = $dados['codigo'];
        unset($dados['codigo']);
        $table = 'autor';
        $where = 'codigo = ?';
        return (new Banco($table))
            ->update(columns: array_keys($dados), values: array_values($dados), where: $where, params: [$codigo]);
    }

    public static function remover($Dados)
    {
        $table = 'autor';

        $retorno = (new Banco($table))->removefunuser($Dados);
    }

    

}
