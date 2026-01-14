<?php
require_once("../include/initialize.php");

if (!isset($_SESSION['ADMIN_USERID'])) {
	redirect(web_root . "login.php");
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {

	case 'add':
		doInsert();
		break;

	case 'edit':
		doEdit();
		break;

	case 'delete':
		doDelete();
		break;

	case 'photos':
		doupdateimage();
		break;
}

/* ============================
   INSERTAR USUARIO
============================ */

function doInsert()
{
	global $mydbLlamadas; // Agregamos la conexión global

	if (isset($_POST['save'])) {
		if (
			$_POST['U_NAME'] == "" || $_POST['U_USERNAME'] == "" ||
			$_POST['U_PASS'] == "" || $_POST['U_ROLE'] == "" ||
			$_POST['U_REGIONAL'] == ""
		) {
			message("Todos los campos son obligatorios!", "error");
			redirect('index.php?view=add');
		} else {
			// Escapamos valores para seguridad
			$nombre = $mydbLlamadas->escape_value($_POST['U_NAME']);
			$username = $mydbLlamadas->escape_value($_POST['U_USERNAME']);
			$pass = sha1($_POST['U_PASS']);
			$rol = $mydbLlamadas->escape_value($_POST['U_ROLE']);
			$regional = $mydbLlamadas->escape_value($_POST['U_REGIONAL']);

			// Al usar AUTO_INCREMENT (Opción A), NO enviamos UserID
			$sql = "INSERT INTO usuarios (Nombre, Username, Pass, Rol, Regional, Picloc) 
                    VALUES ('{$nombre}', '{$username}', '{$pass}', '{$rol}', '{$regional}', 'photos/default.png')";

			$mydbLlamadas->setQuery($sql);
			if ($mydbLlamadas->executeQuery()) {
				message("Nuevo usuario creado con éxito!", "success");
			} else {
				message("Error al guardar en la base de datos.", "error");
			}
			redirect("index.php");
		}
	}
}
/* ============================
   EDITAR USUARIO
============================ */
function doEdit()
{
	global $mydbLlamadas;

	if (isset($_POST['save'])) {

		$sql = "
            UPDATE usuarios SET
                Nombre   = '" . $mydbLlamadas->escape_value($_POST['U_NAME']) . "',
                Username = '" . $mydbLlamadas->escape_value($_POST['U_USERNAME']) . "',
                Rol      = '" . $mydbLlamadas->escape_value($_POST['U_ROLE']) . "',
                Regional = '" . $mydbLlamadas->escape_value($_POST['U_REGIONAL']) . "'
        ";

		if (!empty($_POST['U_PASS'])) {
			$sql .= ", Pass = '" . sha1($_POST['U_PASS']) . "'";
		}

		$sql .= " WHERE UserID = " . (int) $_POST['USERID'];

		$mydbLlamadas->setQuery($sql);
		$mydbLlamadas->executeQuery();

		message("Usuario actualizado correctamente", "success");
		redirect("index.php");
	}
}

/* ============================
   ELIMINAR USUARIO
============================ */
function doDelete()
{
	global $mydbLlamadas;

	$id = (int) $_GET['id'];

	// Obtener rol del usuario a eliminar
	$mydbLlamadas->setQuery("
        SELECT Rol
        FROM usuarios
        WHERE UserID = {$id}
        LIMIT 1
    ");
	$user = $mydbLlamadas->loadSingleResult();

	// No permitir borrar administradores
	if ($user && $user->Rol == 'Administrador') {
		message("No se puede eliminar un usuario Administrador", "error");
		redirect("index.php");
	}

	$mydbLlamadas->setQuery("DELETE FROM usuarios WHERE UserID = {$id}");
	$mydbLlamadas->executeQuery();

	message("Usuario eliminado correctamente", "success");
	redirect("index.php");
}

/* ============================
   ACTUALIZAR FOTO
============================ */

function doupdateimage()
{
	global $mydbLlamadas; // Usar la conexión a la BD llamadas

	$id = (int) $_GET['id'];
	$errofile = $_FILES['photo']['error'];
	$temp = $_FILES['photo']['tmp_name'];
	$myfile = $_FILES['photo']['name'];

	// Definimos la ruta donde se guardará (asegúrate de que la carpeta exista)
	$location = "photos/" . $myfile;

	if ($errofile > 0) {
		message("No se seleccionó ninguna imagen o hay un error en el archivo.", "error");
		redirect("index.php?view=view&id=" . $id);
	} else {
		$image_size = getimagesize($temp);

		if ($image_size == FALSE) {
			message("El archivo subido no es una imagen válida.", "error");
			redirect("index.php?view=view&id=" . $id);
		} else {
			// Movemos el archivo físicamente al servidor
			move_uploaded_file($temp, $location);

			// ACTUALIZACIÓN MANUAL EN LA BD LLAMADAS
			// Escapamos la ruta por seguridad
			$picPath = $mydbLlamadas->escape_value($location);

			$sql = "UPDATE usuarios SET Picloc = '{$picPath}' WHERE UserID = {$id}";

			$mydbLlamadas->setQuery($sql);

			if ($mydbLlamadas->executeQuery()) {
				message("¡Imagen de perfil actualizada correctamente!", "success");
			} else {
				message("La imagen se subió pero no se pudo actualizar en la base de datos.", "error");
			}

			redirect("index.php?view=view&id=" . $id);
		}
	}
}
?>