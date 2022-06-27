<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/Biblioteca/models/conn.php');

class Livro
{
    private $codigo;
    private $titulo;
    private $ano;
    private $editora;
    private $edicao;
    private $genero;
    private $autor_codigo;   

    public function __construct($codigo,$titulo,$ano,$editora,$edicao,$genero,$autor_codigo)
    {
        $this->codigo = $codigo;
        $this->titulo = $titulo;
        $this->ano = $ano;
        $this->editora = $editora;
        $this->edicao = $edicao;
        $this->genero = $genero;
        $this->autor_codigo = $autor_codigo;
    }

    
}
