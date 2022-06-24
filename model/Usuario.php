<?php

class Usuario
{
    private $cpf;
    private $nome;
    private $senha;
    private $endereco;

    public function __construct($cpf, $nome, $senha, $endereco)
    {
        $this->cpf = $cpf;
        $this->nome = $nome;
        $this->senha = $senha;
        $this->endereco = $endereco;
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
