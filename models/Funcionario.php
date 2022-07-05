<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/conn.php');
class Funcionario
{
    public $cpf;
    public $nome;
    public $senha;

    public function __construct($cpf, $nome, $senha)
    {
        $this->cpf = $cpf;
        $this->nome = $nome;
        $this->senha = $senha;
    }

    public static function fetchAll()
    {
        # Join das tabelas funcionario e autor
        $table = 'funcionario';
        $funcionarios_array = (new Banco($table))->select()->fetchAll();
        $funcionarios = array();
        foreach ($funcionarios_array as $funcionario) {
            $funcionarios[] = new funcionario(
                $funcionario['cpf'],
                $funcionario['nome'],
                $funcionario['senha'],
            );
        }

        return $funcionarios;
    }

    public static function filter($data)
    {
        $where = '';
        foreach ($data as $key => $value) {
            $where .= "$key like '%$value%' and ";
        }
        $where .= ' cpf >= 0 ';
        # Join das tabelas funcionario e autor
        $table = 'funcionario';
        $funcionarios_array = (new Banco($table))->select(where: $where)->fetchAll();
        $funcionarios = array();
        foreach ($funcionarios_array as $funcionario) {
            $funcionarios[] = new funcionario(
                $funcionario['cpf'],
                $funcionario['nome'],
                $funcionario['senha'],
            );
        }

        return $funcionarios;
    }


    public static function login($cpf, $senha)
    {
        $funcionario = self::getFromCpf($cpf);
        if(! is_null($funcionario) && $senha ==  $funcionario->senha){
            return $funcionario;
        }
        return null;
    }

    public static function getFromCpf($cpf) {
        $where = 'cpf = ?';
        $params = array($cpf);
        $funcionario = (new Banco('funcionario'))
            ->select(where: $where, params: $params)
            ->fetch();
        if($funcionario) {
            return new funcionario(
                $funcionario['cpf'],
                $funcionario['nome'],
                $funcionario['senha'],
            );
        }
        return null;
    }

    public static function byGrupo($campo, $columns = [])
    {
        # Join das tabelas autor e funcionario
        $table = 'funcionario';
        $group = $campo;

        $funcionarios = (new Banco($table))->select(group: $group, columns: $columns)->fetchALL(PDO::FETCH_ASSOC);
        return $funcionarios;
    }


    public static function cadastrar($dados)
    {
        $table = 'funcionario';

        (new Banco($table))->insert($dados);
    }

    public static function alterar($dados)
    {
        $cpfOld = $dados['cpfOld'];
        unset($dados['cpfOld']);
        $table = 'funcionario';
        $where = 'cpf = ?';
        return (new Banco($table))
            ->update(columns: array_keys($dados), values: array_values($dados), where: $where, params: [$cpfOld]);
    }

    public static function remover($Dados)
    {
        $table = 'funcionario';

        $retorno = (new Banco($table))->removefunuser($Dados);
        //print_r($retorno->errorInfo());
       // print_r($retorno);
    }

    public static function funcionarioBycpf($campo)
    {
        $params[0] = $campo['cpf'];
        $table = 'funcionario';
        $where = 'cpf = ?';
        $funcionario = (new Banco($table))->select(where: $where, params: $params)->fetchALL(PDO::FETCH_ASSOC);

        return $funcionario;
    }
}

