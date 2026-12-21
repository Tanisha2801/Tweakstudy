<?php
// Database class for the mobile API (mysqli). Credentials come from config.php.
require_once __DIR__ . '/../config_load.php';

class DB_Connect {
    public $con1;

    // PHP 8 throws on an empty query; old code just got false. Keep the old behaviour.
    protected function run($query)
    {
        if (trim((string)$query) === "") {
            return false;
        }
        return mysqli_query($this->con1, $query);
    }

    function __construct() {
        $this->connect();
    }

    public function connect() {
        mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false, like the old mysql_* API
        $con = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if (!$con) {
            die("Connection failed");
        }
        mysqli_set_charset($con, 'utf8mb4');
        $this->con1 = $con;
        return $con;
    }

    public function insert($query) {
        return $this->run($query);
    }

    public function insert_id($query) {
        $this->run($query);
        return mysqli_insert_id($this->con1);
    }

    public function update_id($query) {
        $this->run($query);
        return mysqli_insert_id($this->con1);
    }

    public function update($query) {
        return $this->run($query);
    }

    public function delete($query) {
        return $this->run($query);
    }

    public function select($query) {
        $res = $this->run($query);
        if ($res === false) {
            // PHP 8 throws a TypeError if code reads a failed result, so return an empty one and log the error.
            error_log("SQL error: " . mysqli_error($this->con1) . " | " . $query);
            return mysqli_query($this->con1, "SELECT 1 FROM DUAL WHERE 1=0");
        }
        return $res;
    }
}

// mysqli has no mysql_field_name(); this replaces it.
if (!function_exists('mysqli_field_name_at')) {
    function mysqli_field_name_at($result, $index) {
        $f = mysqli_fetch_field_direct($result, $index);
        return $f ? $f->name : '';
    }
}

require_once __DIR__ . "/../request_escape.php";
escape_request_globals((new DB_Connect)->con1);
