<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/conn.php');
class Emprestimo
{
    public $codigo;
    public $dataInicio;
    public $dataExpiracao;
    public $dataDevolucao;
    public $funcionarioCpf;
    public $usuarioCpf;


    public function __construct(    
        $codigo, $dataInicio, $dataExpiracao, $funcionarioCpf, $usuarioCpf, $dataDevolucao = null,
    )
    {
        $this->codigo = $codigo;
        $this->dataInicio = $dataInicio;
        $this->dataExpiracao = $dataExpiracao;
        $this->funcionarioCpf = $funcionarioCpf;
        $this->usuarioCpf = $usuarioCpf;
        $this->dataDevolucao = $dataDevolucao;
    }

    public static function getFromCodigo($codigo) {
        $where = 'codigo = ?';
        $params = array($codigo);
        $emp = (new Banco('emprestimo'))
            ->select(where:$where, params:$params)
            ->fetch();
        if($emp) {
            return new Emp(
                $emp['codigo'],
                $emp['dataInicio'],
                $emp['dataExpiracao'],
                $emp['funcionarioCpf'],
                $emp['usuarioCpf'],
                $emp['dataDevolucao'],
            );
        }
        return null;
    }

    public static function getByCpf($cpf) {
        $where = 'usuario_cpf = ?';
        $params = array($cpf);
        $emps = (new Banco('emprestimo'))
            ->select(where:$where, params:$params)
            ->fetchAll();
        
        $result = array();
        foreach($emps as $emp) {
            $result[] = new Emprestimo(
                $emp['codigo'],
                $emp['datainicio'],
                $emp['dataexpiracao'],
                $emp['funcionario_cpf'],
                $emp['usuario_cpf'],
                $emp['datadevolucao'],
            );
        }
        return $result;
    }

}
