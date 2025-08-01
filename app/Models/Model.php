<?php

namespace app\Models;

use mysqli;
use Exception;
use Lib\Response;

class Model
{
    private $host = DB_HOST;
    private $user = DB_USER;
    private $name = DB_NAME;
    private $pass = DB_PASSWORD;
    private $connection;

    private $stm;
    private $query;
    protected $table;
    private $result;
    private $sql;
    private $where;
    private $limit;
    private $order;
    private $join;



    private $param;
    private $type;

    public function __construct()
    {
        $this->sql = "";
        $this->where = "";
        $this->limit = "";
        $this->join = "";
        $this->order = "";

        $this->param = array();
        $this->type = "";
        $this->connect();
    }

    private function connect()
    {

        $this->connection = new mysqli($this->host, $this->user, $this->pass, $this->name);

        if ($this->connection->connect_error) {
            echo (json_encode(($this->connection->connect_error)));
            die();
        }
    }

    private function execute_query()
    {
        $this->sql =
            "{$this->sql} {$this->join} {$this->where} {$this->order} {$this->limit} ";
        // die($this->sql);
        $this->query = 0;
        if ($this->param) {
            $this->stm = $this->connection->prepare($this->sql);
            if ($this->stm) {
                $this->type = ($this->type == null) ? str_repeat("s", count($this->param)) : $this->type;
                $this->stm->bind_param($this->type, ...$this->param);
                $this->stm->execute();
                $this->query = $this->stm->get_result();
            }
        } else {
            $this->query = $this->connection->query($this->sql);
        }

        $this->sql = "";
        $this->where = "";
        $this->limit = "";
        $this->join = "";
        $this->order = "";

        $this->param = array();
        $this->type = "";
        return $this;
    }
    private function get_result()
    {
        $this->result =array();

        if ($this->query) {
            $this->result = $this->query->fetch_all(MYSQLI_ASSOC);
        }else{
            $this->result["error"] = $this->connection->error;
        }

        return $this->result;
    }
    private function prepare_condition(&$operator, &$value, &$data)
    {
        if ($value == null) {
            $value = $operator;
            $operator = "=";
        }

        if (is_array($value)) {
            $operator = "IN";
            $data = str_repeat("?,", count($value) - 1);
            $this->param = array_merge($this->param, $value,);
        } else {
            $this->param[] = $value;
        }
    }
    public function first()
    {
        $this->result = $this->execute_query()->get_result();
 
        if(!empty($this->result) && !isset($this->result["error"])){
            
            $this->result = $this->result[0];
        }

        return $this->result;
    }
    public function get()
    {
        $this->result = $this->execute_query()->get_result();
        
        return $this->result;
    }
    public function all()
    {
        $this->select("*");

        return $this;
    }

    public function select(...$columns)
    {
        $columns = implode(",", $columns);
        $this->sql = "SELECT {$columns} FROM {$this->table}";
        
        return $this;
    }

    public function find($id)
    {
        $this->where("ID", $id);
        $this->type = "i";

        return $this->first();
    }

    public function where($column, $operator, $value = null)
    {
        $data = "";

        $this->prepare_condition($operator, $value, $data);

        if ($this->sql == "") {
            $this->select("*");
        }

        $this->where = "WHERE ({$column} {$operator} ({$data}?)) ";

        return $this;
    }

    public function or($column, $operator, $value = null)
    {
        $data = "";

        $this->prepare_condition($operator, $value, $data);

        if ($this->sql == "") {
            $this->select("*");
        }

        if ($this->where == "") {
            $this->where = "WHERE ({$column} {$operator} ({$data}?))";
        } else {
            $this->where = "{$this->where} OR ({$column} {$operator} ({$data}?))";
        }

        return $this;
    }

    public function and($column, $operator, $value = null)
    {
        $data = "";

        $this->prepare_condition($operator, $value, $data);

        if ($this->sql == "") {
            $this->select("*");
        }

        if ($this->where == "") {
            $this->where = "WHERE ({$column} {$operator} ({$data}?))";
        } else {
            $this->where = "{$this->where} AND ({$column} {$operator} ({$data}?))";
        }

        return $this;
    }

    public function take($ini, $cant)
    {
        $this->limit = "LIMIT {$ini},{$cant}";
        return $this;
    }

    public function order($column, $orden = "ASC")
    {
        $this->order = "ORDER BY {$column} {$orden}";
        return $this;
    }

    public function insert($data)
    {
        $key = implode(" , ", array_keys($data));
        $data = array_values($data);
        $values = str_repeat("?,", count($data) - 1);

        $this->sql = "INSERT INTO {$this->table} ({$key}) VALUES ({$values}?)";
        $this->param = $data;

        $this->execute_query();

        $rows = $this->connection->affected_rows;

        if ($rows > 0) {
            $this->result = array("id" => $this->connection->insert_id);
        } else {
            $this->result =  array("error" => $this->connection->error);
        }

        return $this->result;
    }
    public function update($id, $data)
    {

        $key = implode("=?, ", array_keys($data));
        $data = array_values($data);

        $this->sql = "UPDATE {$this->table} SET {$key}=?";

        $this->param = $data;

        return $this;
    }
    public function update_by_id($id, $data)
    {
        $key = implode("=?, ", array_keys($data));
        $data = array_values($data);

        $this->sql = "UPDATE {$this->table} SET {$key}=?";

        $this->param = $data;

        $this->where("ID", $id);

        $this->execute_query();
        
        if ($this->connection->error == "") {
            $this->result =  array("data" => true);
        } else {
            $this->result =  array("error" => $this->connection->error);
        }

        return $this->result;
    }

    public function query($sql)
    {
        $this->sql = $sql;
        return $this->result;
    }

    public function delete()
    {
        //$sql= "UPDATE {$this->table} SET STAT=0"
        $this->sql = "DELETE FROM {$this->table}";
        return $this;
    }

    public function delete_by_id($id)
    {
        //$sql= "UPDATE {$this->table} SET STAT=0 WHERE ID = {$id}";
        $this->sql = "DELETE FROM {$this->table}";
        $this->where("ID", $id);

        $this->execute_query();
        $row = $this->connection->affected_rows;
        if ($row > 0) {
            $this->result = true;
        } else {
            $this->result = false;
        }

        return $this->result;
    }

    public function join($type, $table, $left, $right)
    {
        $this->join = $this->join . " {$type} JOIN {$table} ON {$this->table}.{$left}={$table}.{$right}";
        return $this;
    }

    public function paginate($cant = 5)
    {
        $page = isset($_GET['page']) ? $_GET['page'] : 1;
        $ini = ($page - 1) * $cant;

        if ($this->sql !== "") {
            $this->sql = str_replace("SELECT", "SELECT SQL_CALC_FOUND_ROWS ", $this->sql);
        } else {
            $this->select("SQL_CALC_FOUND_ROWS *");
        }

        //$this->order("ID","DESC");
        $this->take($ini, $cant);

        $data = $this->get();

        $this->sql = "SELECT FOUND_ROWS() as total;";

        $total = $this->first()["data"]['total'];

        $uri = get_uri(true);

        $last_page = ceil($total / $cant);

        $next_page = $page == $last_page ? null : replace_uri_var("page", ($page + 1));/*"/{$uri}?page=" . ($page + 1)*/;
        $prev_page = $page == 1 ? null : replace_uri_var("page", ($page - 1));

        $this->result = [
            'current_page' => $page,
            'total' => $total,
            'last_page' => $last_page,
            'from' => ($ini + 1),
            'to' => ($ini + count($data)),
            'uri' => $uri,
            'next_page' => $next_page,
            'prev_page' => $prev_page,
            'data' => $data['data']
        ];

        return $this->result;
    }

    /*
    private function convertion_array($data){
        array_walk_recursive($data, function (&$item, $key) {
            if (!mb_detect_encoding($item, "utf-8", true)) {
                $item = utf8_encode($item);
            }

            $item = strtoupper($item);
        });
    }*/
}
