<?php
require_once("config.php");

class Database
{

	var $sql_string = '';
	var $error_no = 0;
	var $error_msg = '';
	public $last_query;

	private $conn;
	private $magic_quotes_active;
	private $real_escape_string_exists;
	private $db_type;

	/**
	 * Constructor
	 * $db_type: default | llamadas
	 */
	function __construct($db_type = 'default')
	{
		$this->db_type = $db_type;
		$this->open_connection();
		$this->magic_quotes_active = get_magic_quotes_gpc();
		$this->real_escape_string_exists = function_exists("mysqli_real_escape_string");
	}

	/**
	 * Abrir conexión según tipo
	 */
	public function open_connection()
	{

		switch ($this->db_type) {

			// 🔹 BD LLAMADAS
			case 'llamadas':
				$this->conn = mysqli_connect(
					server_llamadas,
					user_llamadas,
					pass_llamadas,
					database_llamadas
				);
				break;

			// 🔹 BD ORIGINAL (DEFAULT)
			default:
				$this->conn = mysqli_connect(
					server,
					user,
					pass,
					database_name
				);
				break;
		}

		if (!$this->conn) {
			die("Problema en la conexión a la base de datos ({$this->db_type})");
		}
	}

	function setQuery($sql = '')
	{
		$this->sql_string = $sql;
	}

	function executeQuery()
	{
		$result = mysqli_query($this->conn, $this->sql_string);
		$this->confirm_query($result);
		return $result;
	}

	private function confirm_query($result)
	{
		if (!$result) {
			$this->error_no = mysqli_errno($this->conn);
			$this->error_msg = mysqli_error($this->conn);
			die("Error SQL ({$this->db_type}): " . $this->error_msg);
		}
		return $result;
	}

	function loadResultList($key = '')
	{
		$cur = $this->executeQuery();
		$array = array();

		while ($row = mysqli_fetch_object($cur)) {
			if ($key) {
				$array[$row->$key] = $row;
			} else {
				$array[] = $row;
			}
		}

		mysqli_free_result($cur);
		return $array;
	}

	function loadSingleResult()
	{
		$cur = $this->executeQuery();
		$row = mysqli_fetch_object($cur);
		mysqli_free_result($cur);
		return $row;
	}

	function getFieldsOnOneTable($tbl_name)
	{
		$this->setQuery("DESC " . $tbl_name);
		$rows = $this->loadResultList();

		$fields = array();
		foreach ($rows as $row) {
			$fields[] = $row->Field;
		}
		return $fields;
	}

	public function fetch_array($result)
	{
		return mysqli_fetch_array($result);
	}

	public function num_rows($result_set)
	{
		return mysqli_num_rows($result_set);
	}

	public function insert_id()
	{
		return mysqli_insert_id($this->conn);
	}

	public function affected_rows()
	{
		return mysqli_affected_rows($this->conn);
	}

	public function escape_value($value)
	{
		if ($this->real_escape_string_exists) {
			if ($this->magic_quotes_active) {
				$value = stripslashes($value);
			}
			$value = mysqli_real_escape_string($this->conn, $value);
		} else {
			if (!$this->magic_quotes_active) {
				$value = addslashes($value);
			}
		}
		return $value;
	}

	public function __destruct()
	{
		if (isset($this->conn)) {
			mysqli_close($this->conn);
			unset($this->conn);
		}
	}
}

/* =====================================================
   INSTANCIAS GLOBALES
===================================================== */

// 🔹 BD ORIGINAL (NO SE ROMPE NADA)
$mydb = new Database();

// 🔹 BD LLAMADAS
$mydbLlamadas = new Database('llamadas');

?>