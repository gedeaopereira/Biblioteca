<?php

class Banco
{

    private $serverName = "localhost:3306";
    private $username = "root";
    private $password = "";
    private $database = "sistemabiblioteca";
    private $table = "";
    private $conn = null;

    public function __construct($table = null)
    {
        $this->table = $table;
        try {
            $this->conn = new PDO("mysql:host=$this->serverName;dbname=$this->database", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return true;
        } catch (PDOException $e) {
            $erro = $e;
            return $erro;
        }
    }


    public function close()
    {
        $this->conn = null;
    }

    public function execute($query, $params = [])
    {
        //print_r($query);
        //print_r($params);
        $stmt = $this->conn->prepare($query);
        try {
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            //print_r($e);
            return $stmt;
        }
    }

    public function insert($values)
    {
        $fields = array_keys($values);
        $binds = array_pad([], count($fields), '?');

        $query = 'INSERT INTO ' . $this->table . '(' . implode(',', $fields) . ') values (' . implode(',', $binds) . ')';
        $valido = $this->execute($query, array_values($values));
        $retorno['id'] = $this->conn->lastInsertId();
        $retorno['erro'] = $valido->errorInfo();
        return $retorno;
    }

    public function select($columns = [], $where = null, $params = [], $order = null, $limit = null, $group = null)
    {
        $columns = count($columns) > 0 ? implode(',', $columns) : '*';
        $where = strlen($where) ? ' where ' . $where : '';
        $order = strlen($order) ? ' order by ' . $order : '';
        $limit = strlen($limit) ? ' limit ' . $limit : '';
        $group = strlen($group) ? ' GROUP BY ' . $group : '';

        $query = 'select ' . $columns . ' from ' . $this->table . '' . $where . '' . $order . '' . $limit . '' . $group;
        return $this->execute($query, $params);
    }

    public function update($columns = [],  $values = [], $where = null, $params = [])
    {
        $update = array();
        for ($i = 0; $i < count($columns); $i++) {
            $update[] = $columns[$i] . ' = ' . '\'' . $values[$i] . '\'';
        }
        $update = implode(',', $update);
        $where = strlen($where) ? ' where ' . $where : ',';

        $query = 'update ' .  $this->table . ' set ' . $update . ' ' . $where . ';';
        return $this->execute($query, $params);
        
    }

    public function remove($values)
    {
        $query = 'DELETE FROM ' .  $this->table . ' where ' .  implode(" = ? and ", array_keys($values)) . " = ? ';'";
        return $this->execute($query, array_values($values));
    }

    public function removefunuser($values, $params = [])
    {
        $query = 'DELETE FROM ' .  $this->table . ' where cpf = ' . array_values($values)[0];
        return $this->execute($query, $params);
    }

    public function removeautor($values, $params = [])
    {
        $query = 'DELETE FROM ' .  $this->table . ' where codigo = ' . array_values($values)[0];
        return $this->execute($query, $params);
    }
}
