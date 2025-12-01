<?php

class Database{
    protected $host;
    protected $user;
    protected $password;
    protected $db_name;
    protected $conn;

    public function __construct()
    {
        $this->getConfig();
        $this->conn = new mysqli($this->host,$this->user,$this->password,$this->db_name);
    }

    private function getConfig(){
        include_once("config.php");
        $this->host = $config['host'];
        $this->user = $config["username"];
        $this->password = $config["password"];
        $this->db_name = $config["db_name"];
    }

    public function query($sql){
        return $this->conn->query($sql);
    }

    public function get($table,$where=null){
        if($where){
            $where = " WHERE " . $where;
        } else {
            $where = "";
        }

        $sql = "SELECT * FROM " . $table . $where;
        $sql = $this->conn->query($sql);
        return $sql->fetch_assoc();
    }

    public function insert($table, $data){
        if(is_array($data)){
            foreach($data as $key => $val){
                $column[] = $key;
                $value[] = "'{$val}'";
            }
            $columns = implode(",", $column);
            $values = implode(",", $value);
        }

        $sql = "INSERT INTO " . $table . " (" . $columns . ") VALUES (" . $values . ")";
        $exec = $this->conn->query($sql);

        return $exec ? true : false;
    }

    public function update($table,$data,$where){
        if(is_array($data)){
            foreach($data as $key => $val){
                $update_value[] = "$key = '{$val}'";
            }
            $update_value = implode(",", $update_value);
        }

        $sql = "UPDATE " . $table . " SET " . $update_value . " WHERE " . $where;
        $exec = $this->conn->query($sql);

        return $exec ? true : false;
    }

    public function delete($table,$filter){
        $sql = "DELETE FROM " . $table . " " . $filter;
        $exec = $this->conn->query($sql);

        return $exec ? true : false;
    }
}

?>
