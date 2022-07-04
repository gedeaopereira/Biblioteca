<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/conn.php');

class Livro
{
    public $codigo;
    public $titulo;
    public $ano;
    public $editora;
    public $edicao;
    public $genero;
    public $autor_codigo;

    public function __construct($codigo, $titulo, $ano, $editora, $edicao, $genero, $autor)
    {
        $this->codigo = $codigo;
        $this->titulo = $titulo;
        $this->ano = $ano;
        $this->editora = $editora;
        $this->edicao = $edicao;
        $this->genero = $genero;
        $this->autor = $autor;
    }

    public static function fetchAll()
    {
        # Join das tabelas livro e autor
        $table = 'autor a join livro l on l.autor_codigo = a.codigo';
        $livros_array = (new Banco($table))->select()->fetchAll();
        $livros = array();
        foreach ($livros_array as $livro) {
            $livros[] = new Livro(
                $livro['codigo'],
                $livro['titulo'],
                $livro['ano'],
                $livro['editora'],
                $livro['edicao'],
                $livro['genero'],
                $livro['nome']
            );
        }

        return $livros;
    }

    public static function filter($data)
    {
        $where = '';
        foreach ($data as $key => $value) {
            $where .= "$key like '%$value%' and ";
        }
        $where .= ' l.codigo >= 0 ';
        # Join das tabelas livro e autor
        $table = 'livro l join autor a on l.autor_codigo = a.codigo';
        $livros_array = (new Banco($table))->select(where: $where)->fetchAll();
        $livros = array();
        foreach ($livros_array as $livro) {
            $livros[] = new Livro(
                $livro['codigo'],
                $livro['titulo'],
                $livro['ano'],
                $livro['editora'],
                $livro['edicao'],
                $livro['genero'],
                $livro['nome']
            );
        }

        return $livros;
    }


    public static function getByEmprestimo($codigo_emp)
    {


        # Join das tabelas livroxemprestimo e livro
        $table = 'livroxemprestimo le join livro l on le.livro_codigo = l.codigo join autor a on a.codigo = l.autor_codigo';
        $where = 'le.emprestimo_codigo = ?';
        $params = array($codigo_emp);
        $order = 'datainicio DESC';
        $livros_array = (new Banco($table))->select(where: $where, params: $params, order: $order)->fetchAll();
        $livros = array();
        foreach ($livros_array as $livro) {
            $livros[] = new Livro(
                $livro['codigo'],
                $livro['titulo'],
                $livro['ano'],
                $livro['editora'],
                $livro['edicao'],
                $livro['genero'],
                $livro['nome']
            );
        }

        return $livros;
    }

    public static function byGrupo($campo, $columns = [])
    {
        # Join das tabelas autor e livro
        $table = 'livro l join autor a on a.codigo = l.autor_codigo';
        $group = $campo;

        $livros = (new Banco($table))->select(group: $group, columns: $columns)->fetchALL(PDO::FETCH_ASSOC);
        return $livros;
    }

    public static function livroByCodigo($campo)
    {
        $params[0] = $campo['codigo'];
        $table = 'livro';
        $where = 'codigo = ?';
        $livro = (new Banco($table))->select(where: $where, params: $params)->fetchALL(PDO::FETCH_ASSOC);

        return $livro;
    }

    public static function cadastrar($dados)
    {
        $table = 'livro';

        (new Banco($table))->insert($dados);
    }

    public static function alterar($dados)
    {
        $table = 'livro';
        $where = 'codigo = ?';
        (new Banco($table))
            ->update(columns: array_keys($dados), values: array_values($dados), where: $where, params: [$dados['codigo']]);
    }

    public static function remover($Dados)
    {
        $table = 'livro';

        $retorno = (new Banco($table))->remove($Dados);
        print_r($retorno->errorInfo());
        print_r($retorno);
    }

    public static function getDisponiveis()
    {
        $where = 'l.codigo not in (select livro_codigo from livroxemprestimo join emprestimo on codigo = emprestimo_codigo where datadevolucao is null)';
        $table = 'autor a join livro l on l.autor_codigo = a.codigo';
        $livros_array = (new Banco($table))->select(where: $where)->fetchAll();
        $livros = array();
        foreach ($livros_array as $livro) {
            $livros[] = new Livro(
                $livro['codigo'],
                $livro['titulo'],
                $livro['ano'],
                $livro['editora'],
                $livro['edicao'],
                $livro['genero'],
                $livro['nome']
            );
        }
        return $livros;
    }
}
