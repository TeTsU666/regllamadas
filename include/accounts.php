<?php
require_once('database.php');

class User
{
	protected static $tblname = "usuarios";
	protected static $db_connection = 'llamadas';

	function dbfields()
	{
		global $mydbLlamadas;
		return $mydbLlamadas->getfieldsononetable(self::$tblname);
	}

	function listofuser()
	{
		global $mydbLlamadas;
		$mydbLlamadas->setQuery("SELECT * FROM " . self::$tblname);
		return $cur;
	}

	function find_user($id = "", $user_name = "")
	{
		global $mydbLlamadas;
		$mydbLlamadas->setQuery("SELECT * FROM " . self::$tblname . " 
            WHERE UserID = {$id} OR Username = '{$user_name}'");
		$cur = $mydbLlamadas->executeQuery();
		$row_count = $mydbLlamadas->num_rows($cur);
		return $row_count;
	}

	function userAuthentication($USERNAME, $h_pass)
	{
		global $mydbLlamadas;

		// Query actualizada con los campos correctos
		$mydbLlamadas->setQuery("SELECT * FROM `" . self::$tblname . "` 
            WHERE `Username` = '" . $USERNAME . "' AND `Pass` = '" . $h_pass . "'");
		$cur = $mydbLlamadas->executeQuery();

		if ($cur == false) {
			die(mysqli_error($mydbLlamadas->conn));
		}

		$row_count = $mydbLlamadas->num_rows($cur);

		if ($row_count == 1) {
			$user_found = $mydbLlamadas->loadSingleResult();

			// Actualizado con los campos correctos de tu tabla
			$_SESSION['ADMIN_USERID'] = $user_found->UserID;
			$_SESSION['ADMIN_FULLNAME'] = $user_found->Nombre;      // Cambiado de FullName a Nombre
			$_SESSION['ADMIN_USERNAME'] = $user_found->Username;
			$_SESSION['ADMIN_ROLE'] = $user_found->Rol;            // Cambiado de Role a Rol
			$_SESSION['ADMIN_REGIONAL'] = $user_found->Regional;   // Nuevo campo
			$_SESSION['ADMIN_PICLOC'] = $user_found->Picloc;       // Cambiado de PicLoc a Picloc

			return true;
		} else {
			return false;
		}
	}

	function single_user($id = "")
	{
		global $mydbLlamadas;
		$mydbLlamadas->setQuery("SELECT * FROM " . self::$tblname . " 
                WHERE UserID = '{$id}' LIMIT 1");
		$cur = $mydbLlamadas->loadSingleResult();
		return $cur;
	}

	function get_user_by_username($username = "")
	{
		global $mydbLlamadas;
		$mydbLlamadas->setQuery("SELECT * FROM " . self::$tblname . " 
                WHERE Username = '{$username}' LIMIT 1");
		$cur = $mydbLlamadas->loadSingleResult();
		return $cur;
	}

	function get_users_by_regional($regional = "")
	{
		global $mydbLlamadas;
		$mydbLlamadas->setQuery("SELECT * FROM " . self::$tblname . " 
                WHERE Regional = '{$regional}' ORDER BY Nombre ASC");
		return $mydbLlamadas->loadResultList();
	}

	/*---Instantiation of Object dynamically---*/
	static function instantiate($record)
	{
		$object = new self;

		foreach ($record as $attribute => $value) {
			if ($object->has_attribute($attribute)) {
				$object->$attribute = $value;
			}
		}
		return $object;
	}

	/*--Cleaning the raw data before submitting to Database--*/
	private function has_attribute($attribute)
	{
		return array_key_exists($attribute, $this->attributes());
	}

	protected function attributes()
	{
		global $mydbLlamadas;
		$attributes = array();

		foreach ($this->dbfields() as $field) {
			if (property_exists($this, $field)) {
				$attributes[$field] = $this->$field;
			}
		}
		return $attributes;
	}

	protected function sanitized_attributes()
	{
		global $mydbLlamadas;
		$clean_attributes = array();

		foreach ($this->attributes() as $key => $value) {
			$clean_attributes[$key] = $mydbLlamadas->escape_value($value);
		}
		return $clean_attributes;
	}

	/*--Create,Update and Delete methods--*/
	public function save()
	{
		return isset($this->UserID) ? $this->update() : $this->create();
	}

	public function create()
	{
		global $mydbLlamadas;

		$attributes = $this->sanitized_attributes();
		$sql = "INSERT INTO " . self::$tblname . " (";
		$sql .= join(", ", array_keys($attributes));
		$sql .= ") VALUES ('";
		$sql .= join("', '", array_values($attributes));
		$sql .= "')";

		$mydbLlamadas->setQuery($sql);

		if ($mydbLlamadas->executeQuery()) {
			$this->UserID = $mydbLlamadas->insert_id();
			return true;
		} else {
			return false;
		}
	}

	public function update($id = "")
	{
		global $mydbLlamadas;

		$attributes = $this->sanitized_attributes();
		$attribute_pairs = array();

		foreach ($attributes as $key => $value) {
			$attribute_pairs[] = "{$key}='{$value}'";
		}

		$sql = "UPDATE " . self::$tblname . " SET ";
		$sql .= join(", ", $attribute_pairs);
		$sql .= " WHERE UserID='{$id}'";

		$mydbLlamadas->setQuery($sql);

		return $mydbLlamadas->executeQuery();
	}

	public function delete($id = "")
	{
		global $mydbLlamadas;

		$sql = "DELETE FROM " . self::$tblname;
		$sql .= " WHERE UserID='{$id}'";
		$sql .= " LIMIT 1 ";

		$mydbLlamadas->setQuery($sql);

		return $mydbLlamadas->executeQuery();
	}

	// Método para actualizar contraseña
	public function update_password($id = "", $new_password = "")
	{
		global $mydbLlamadas;

		$sql = "UPDATE " . self::$tblname . " SET Pass = '" . $mydbLlamadas->escape_value($new_password) . "' 
                WHERE UserID='{$id}'";

		$mydbLlamadas->setQuery($sql);

		return $mydbLlamadas->executeQuery();
	}
}