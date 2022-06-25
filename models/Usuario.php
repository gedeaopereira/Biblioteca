<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/conn.php');

class Usuario
{
    private $cpf;
    private $nome;
    private $senha;
    private $endereco;

    public function __construct()
    {
    }

    public function login()
    {
        $where = 'cpf = ? and senha = ?';
        $params = array($this->cpf, $this->senha);
        return (new Banco('usuario1'))
            ->select($where, $params, null, null, null)
            ->fetch();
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
