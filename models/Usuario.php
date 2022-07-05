<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/conn.php');

class Usuario
{
    public $cpf;
    public $nome;
    public $senha;
    public $endereco;

    public function __construct($cpf, $nome, $senha, $endereco)
    {
        $this->cpf = $cpf;
        $this->nome = $nome;
        $this->senha = $senha;
        $this->endereco = $endereco;
    }

    public static function login($cpf, $senha)
    {
        $usuario = self::getFromCpf($cpf);
        if (!is_null($usuario) && $senha ==  $usuario->senha) {
            return $usuario;
        }
        return null;
    }

    public static function getFromCpf($cpf)
    {
        $where = 'cpf = ?';
        $params = array($cpf);
        $usuario = (new Banco('usuario'))
            ->select(where: $where, params: $params)
            ->fetch();
        if ($usuario) {
            return new Usuario(
                $usuario['cpf'],
                $usuario['nome'],
                $usuario['senha'],
                $usuario['endereco'],
            );
        }
        return null;
    }


    public static function fetchAll()
    {
        # Join das tabelas usuario e autor
        $table = 'usuario';
        $usuarios_array = (new Banco($table))->select()->fetchAll();
        $usuarios = array();
        foreach ($usuarios_array as $usuario) {
            $usuarios[] = new usuario(
                $usuario['cpf'],
                $usuario['nome'],
                $usuario['senha'],
                $usuario['endereco'],
            );
        }

        return $usuarios;
    }

    public static function filter($data)
    {
        $where = '';
        foreach ($data as $key => $value) {
            $where .= "$key like '%$value%' and ";
        }
        $where .= ' cpf >= 0 ';
        # Join das tabelas usuario e autor
        $table = 'usuario';
        $usuarios_array = (new Banco($table))->select(where: $where)->fetchAll();
        $usuarios = array();
        foreach ($usuarios_array as $usuario) {
            $usuarios[] = new usuario(
                $usuario['cpf'],
                $usuario['nome'],
                $usuario['senha'],
                $usuario['endereco'],
            );
        }

        return $usuarios;
    }


    public static function byGrupo($campo, $columns = [])
    {
        # Join das tabelas autor e usuario
        $table = 'usuario';
        $group = $campo;

        $usuarios = (new Banco($table))->select(group: $group, columns: $columns)->fetchALL(PDO::FETCH_ASSOC);
        return $usuarios;
    }


    public static function cadastrar($dados)
    {
        $table = 'usuario';

        (new Banco($table))->insert($dados);
    }

    public static function alterar($dados)
    {
        $cpfOld = $dados['cpfOld'];
        unset($dados['cpfOld']);
        $table = 'usuario';
        $where = 'cpf = ?';
        return (new Banco($table))
            ->update(columns: array_keys($dados), values: array_values($dados), where: $where, params: [$cpfOld]);
    }

    public static function remover($Dados)
    {
        $table = 'usuario';

        $retorno = (new Banco($table))->removefunuser($Dados);
        //print_r($retorno->errorInfo());
        //print_r($retorno);
    }

    public static function usuarioBycpf($campo)
    {
        $params[0] = $campo['cpf'];
        $table = 'usuario';
        $where = 'cpf = ?';
        $usuario = (new Banco($table))->select(where: $where, params: $params)->fetchALL(PDO::FETCH_ASSOC);

        return $usuario;
    }
}
