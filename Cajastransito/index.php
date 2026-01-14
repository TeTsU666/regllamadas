<?php
require_once("../include/initialize.php");
if (!isset($_SESSION['ADMIN_USERID'])) {
	redirect(web_root . "admin/index.php");
}

$view = (isset($_GET['view']) && $_GET['view'] != '') ? $_GET['view'] : '';
$title = "Cajas en transito";
$header = $view;
switch ($view) {
	case 'list':
		$content = 'list.php';
		break;

	case 'add':
		$content = 'add.php';
		break;

	case 'edit':
		$content = 'edit.php';
		break;
	case 'view':
		$content = 'view.php';
		break;
	case 'ver_cajas':
		$content = 'ver_cajas_empresa.php';
		break;
	case 'importar_cajas':
		$content = 'importar_cajas.php';
		break;
	case 'exportar_cajas':
		$content = 'exportar_cajas.php';
		break;
	default:
		$content = 'list.php';
}
require_once("../theme/templates.php");
?>