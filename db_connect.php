<?php
ob_start();

class DB_Connect
{
	public  $con1;

	// PHP 8 throws on an empty query; old code just got false. Keep the old behaviour.
	protected function run($query)
	{
		if (trim((string)$query) === "") {
			return false;
		}
		$res = mysqli_query($this->con1, $query);
		if ($res === false) {
			error_log("SQL error: " . mysqli_error($this->con1) . " | " . substr((string)$query, 0, 30));
		}
		return $res;
	}
	// constructor
	function __construct()
	{
		$this->connect();
	}


	// Connecting to database
	public function connect()
	{

		require_once __DIR__ . '/config_load.php';
		mysqli_report(MYSQLI_REPORT_OFF); // PHP 8.1+ throws by default; keep old behaviour
		$con = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME) or die("Connection Failed...!");
		mysqli_set_charset($con, 'utf8mb4');


		// selecting database
		if (!$con) {
			die("Connection error: " . mysqli_connect_errno());
		}
		mysqli_autocommit($con, true);

		$this->con1 = $con;
		require_once __DIR__ . '/request_escape.php';
		escape_request_globals($con);

		// return database handler
		return $con;
	}



	// Closing database connection
	public function insert($query)
	{

		$res = $this->run($query);

		return $res;
	}


	public function update_id($query)
	{

		$res = $this->run($query);
		$id = mysqli_insert_id($this->con1);
		return $id;
	}
	public function update($query)
	{

		$res = $this->run($query);

		return $res;
	}

	public function delete($query)
	{

		$res = $this->run($query);
		return $res;
	}

	public function select($query)
	{
		$res = $this->run($query);
		if ($res === false) {
			// PHP 8 throws a TypeError if code reads a failed result, so return an empty one and log the error.
			error_log("SQL error: " . mysqli_error($this->con1) . " | " . $query);
			return mysqli_query($this->con1, "SELECT 1 FROM DUAL WHERE 1=0");
		}
		return $res;
	}

	public function selectProc($proc)
	{
		$res = mysqli_query($this->con1, $proc);
		if (mysqli_more_results($this->con1)) {
			$this->con1->next_result();
		}
		return $res;
	}
	public function selectProcWithParams($proc, $vars)
	{
		$rs = $this->con1->query($proc);
		//		$this->con1->next_result();
		return $rs = $this->con1->query($vars);
	}


	public function insert_id($query)
	{


		if ($res = $this->run($query)) {
			$id = mysqli_insert_id($this->con1);
			return $id;
		} else {
			return false;
		}
	}
	public function create($query)
	{

		$res = $this->run($query);
		return $res;
	}
	function runQuery($query)
	{
		$result = $this->run($query);
		while ($row = mysqli_fetch_assoc($result)) {
			$resultset[] = $row;
		}
		if (!empty($resultset))
			return $resultset;
	}
	function test()
	{
		echo "sdsfsf";
	}
}
