<?php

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
            ->select($where, $params, null, null, null)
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
}
