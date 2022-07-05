<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/conn.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Livro.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Usuario.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/Funcionario.php');

class Emprestimo
{
    public $codigo;
    public $dataInicio;
    public $dataExpiracao;
    public $dataDevolucao;
    public $funcionarioCpf;
    public $funcionarioNome;
    public $usuarioCpf;
    public $livros;


    public function __construct(
        $codigo,
        $dataInicio,
        $dataExpiracao,
        $funcionarioCpf,
        $funcionarioNome,
        $usuarioCpf,
        $dataDevolucao = null,
        $livros = null
    ) {
        $this->codigo = $codigo;
        $this->dataInicio = $dataInicio;
        $this->dataExpiracao = $dataExpiracao;
        $this->funcionarioCpf = $funcionarioCpf;
        $this->funcionarioNome = $funcionarioNome;
        $this->usuarioCpf = $usuarioCpf;
        $this->livros = $livros;
        $this->dataDevolucao = $dataDevolucao;
    }

    public static function getFromCodigo($codigo)
    {
        $where = 'codigo = ?';
        $params = array($codigo);
        $emp = (new Banco('emprestimo'))
            ->select(where: $where, params: $params)
            ->fetch();
        if ($emp) {
            return new Emprestimo(
                $emp['codigo'],
                new DateTime($emp['datainicio']),
                new DateTime($emp['dataexpiracao']),
                $emp['funcionario_cpf'],
                $emp['usuario_cpf'],
                new DateTime($emp['datadevolucao']),
            );
        }
        return null;
    }

    public static function getByCpf($cpf)
    {
        $where = 'usuario_cpf = ?';
        $params = array($cpf);
        $order = 'datainicio DESC,codigo DESC ';
        $emps = (new Banco('emprestimo join funcionario on cpf = funcionario_cpf'))

            ->select(where: $where, params: $params, order: $order)
            ->fetchAll();

        $result = array();
        foreach ($emps as $emp) {

            $livros = Livro::getByEmprestimo($emp['codigo']);
            $result[] = new Emprestimo(
                $emp['codigo'],
                new DateTime($emp['datainicio']),
                new DateTime($emp['dataexpiracao']),
                $emp['funcionario_cpf'],
                $emp['nome'],
                $emp['usuario_cpf'],
                $emp['datadevolucao'] == null ? null : new DateTime($emp['datadevolucao']),
                $livros
            );
        }
        return $result;
    }

    public static function registrarDevolucao($codigo)
    {
        $emp = self::getFromCodigo($codigo);
        $emp->devolver();
    }

    public static function renovacao($codigo)
    {
        $emp = self::getFromCodigo($codigo);
        $emp->renovar();
    }

    public static function realizar($funcionarioCpf, $usuarioCpf, $codigosLivros)
    {
        $table = 'emprestimo';
        $dados = array(
            'funcionario_cpf' => $funcionarioCpf,
            'usuario_cpf' => $usuarioCpf,
        );
        $Emp = (new Banco($table))->insert($dados);
        //print_r("Código do emp");
        //print_r("$codEmprestimo");
        //print_r($Emp);

        if ($Emp['erro'][0] == '0000') {
            $table = 'livroxemprestimo';
            foreach ($codigosLivros as $codLivro) {
                $dados = array(
                    'livro_codigo' => $codLivro,
                    'emprestimo_codigo' => $Emp['id'],
                );
                (new Banco($table))->insert($dados);
            }
        }
        return $Emp['erro'];
    }

    public function getSituacao()
    {
        $now = new DateTime();
        if ($this->dataDevolucao != null) return 'Finalizado';
        else if ($now > $this->dataExpiracao) return 'Expirado';
        else return 'Emprestado';
    }

    public function devolver()
    {
        $now = new DateTime();
        $dataDevolucao = $now->format('Y-m-d');
        $where = 'codigo = ?';
        $params = array($this->codigo);
        $emp = (new Banco('emprestimo'))
            ->update(columns: ['datadevolucao'], values: [$dataDevolucao], where: $where, params: $params)
            ->fetch();
    }

    public function renovar()
    {
        $dataExpiracao = $this->dataExpiracao->add(new DateInterval('P7D'))->format('Y-m-d');
        $where = 'codigo = ?';
        $params = array($this->codigo);
        $emp = (new Banco('emprestimo'))
            ->update(columns: ['dataexpiracao'], values: [$dataExpiracao], where: $where, params: $params)
            ->fetch();
    }
}
