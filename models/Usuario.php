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
        if(! is_null($usuario) && $senha ==  $usuario->senha){
            return $usuario;
        }
        return null;
    }

    public static function getFromCpf($cpf) {
        $where = 'cpf = ?';
        $params = array($cpf);
        $usuario = (new Banco('usuario'))
            ->select($where, $params, null, null, null)
            ->fetch();
        if($usuario) {
            return new Usuario(
                $usuario['cpf'],
                $usuario['nome'],
                $usuario['senha'],
                $usuario['endereco'],
            );
        }
        return null;
    }

    public function getCpf()
    {
        return  $this->cpf;
    }

    public function getNome()
    {
        return  $this->nome;
    }

    public function getSenha()
    {
        return  $this->senha;
    }

    public function getEndereco()
    {
        return  $this->endereco;
    }

    public function setCpf($cpf)
    {
        $this->cpf = $cpf;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function setSenha($senha)
    {
        $this->senha = $senha;
    }

    public function setEndereco($endereco)
    {
        $this->endereco = $endereco;
    }
}
