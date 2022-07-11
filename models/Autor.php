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
        # Join das tabelas autor e autor
        $table = 'autor';
        $autors_array = (new Banco($table))->select()->fetchAll();
        $autors = array();
        foreach ($autors_array as $autor) {
            $autors[] = new autor(
                $autor['codigo'],
                $autor['nome'],
            );
        }

        return $autors;
    }

    public static function filter($data)
    {
        $where = '';
        foreach ($data as $key => $value) {
            $where .= "$key like '%$value%' and ";
        }
        $where .= ' codigo >= 0 ';
        # Join das tabelas autor e autor
        $table = 'autor';
        $autors_array = (new Banco($table))->select(where: $where)->fetchAll();
        $autors = array();
        foreach ($autors_array as $autor) {
            $autors[] = new autor(
                $autor['codigo'],
                $autor['nome'],
            );
        }

        return $autors;
    }


    public static function login($codigo, $senha)
    {
        $autor = self::getFromCodigo($codigo);
        if(! is_null($autor) && $senha ==  $autor->senha){
            return $autor;
        }
        return null;
    }

    public static function getFromCodigo($codigo) {
        $where = 'codigo = ?';
        $params = array($codigo);
        $autor = (new Banco('autor'))
            ->select(where: $where, params: $params)
            ->fetch();
        if($autor) {
            return new autor(
                $autor['codigo'],
                $autor['nome'],
            );
        }
        return null;
    }

    public static function byGrupo($campo, $columns = [])
    {
        # Join das tabelas autor e autor
        $table = 'autor';
        $group = $campo;

        $autors = (new Banco($table))->select(group: $group, columns: $columns)->fetchALL(PDO::FETCH_ASSOC);
        return $autors;
    }


    public static function cadastrar($dados)
    {
        $table = 'autor';

        (new Banco($table))->insert($dados);
    }

    public static function alterar($dados)
    {
        $codigoOld = $dados['codigoOld'];
        unset($dados['codigoOld']);
        $table = 'autor';
        $where = 'codigo = ?';
        return (new Banco($table))
            ->update(columns: array_keys($dados), values: array_values($dados), where: $where, params: [$codigoOld]);
    }

    public static function remover($Dados)
    {
        $table = 'autor';

        $retorno = (new Banco($table))->removeautor($Dados);
        //print_r($retorno->errorInfo());
       // print_r($retorno);
    }

    public static function AutorByCodigo($campo)
    {
        $params[0] = $campo['codigo'];
        $table = 'autor';
        $where = 'codigo = ?';
        $autor = (new Banco($table))->select(where: $where, params: $params)->fetchALL(PDO::FETCH_ASSOC);

        return $autor;
    }
}
