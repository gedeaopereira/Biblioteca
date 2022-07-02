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
        try {
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute($params);
            if ($result === false) {
                $error = $stmt->errorInfo();
                print_r($error);
                echo "$error[2] ... is the error reported by trigger\n";
            }
            return $stmt;
        } catch (PDOException $e) {
            print_r($e);
            return $e;
        }
    }

    public function insert($values)
    {
        $fields = array_keys($values);
        $binds = array_pad([], count($fields), '?');

        $query = 'INSERT INTO ' . $this->table . '(' . implode(',', $fields) . ') values (' . implode(',', $binds) . ')';
        print_r($query);
        $this->execute($query, array_values($values));

        return $this->conn->lastInsertId();
    }

    public function select($columns = [], $where = null, $params = [], $order = null, $limit = null, $group = null)
    {
        $columns = count($columns) > 0 ? implode(',', $columns) : '*';
        $where = strlen($where) ? ' where ' . $where : '';
        $order = strlen($order) ? ' order by ' . $order : '';
        $limit = strlen($order) ? ' limit ' . $order : '';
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

        $fields =  array_keys($values);

        $query = 'DELETE FROM ' .  $this->table . ' where ' .  implode(" = ? and ", array_keys($values)) . " = ? ';'";
        return $this->execute($query, array_values($values));
    }
}
