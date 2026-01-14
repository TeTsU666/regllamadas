<?php
session_start();
require_once("../include/config.php");
require_once("../include/database.php");

if (!isset($_SESSION['ADMIN_USERID'])) {
    die("Acceso denegado");
}

$empresa = isset($_POST['empresa']) ? $_POST['empresa'] : '';
$fecha_inicio = isset($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : '';
$fecha_fin = isset($_POST['fecha_fin']) ? $_POST['fecha_fin'] : '';
$estado = isset($_POST['estado']) ? $_POST['estado'] : '';
$estadoEsc = $mydbLlamadas->escape_value($estado);

if ($fecha_inicio == '' || $fecha_fin == '') {
    die("Debe seleccionar fechas válidas");
}

$empresaEsc = $mydbLlamadas->escape_value($empresa);
$fechaInicioEsc = $mydbLlamadas->escape_value($fecha_inicio);
$fechaFinEsc = $mydbLlamadas->escape_value($fecha_fin);

/* WHERE dinámico */
$where = "fech_entrega BETWEEN '$fechaInicioEsc' AND '$fechaFinEsc'
          AND estado = '$estadoEsc'";


if ($empresa !== "TODAS") {
    $where .= " AND empresa = '$empresaEsc'";
}

/* Consulta */
$mydbLlamadas->setQuery("
    SELECT 
        empresa,
        sol_por,
        id_caja,
        fech_entrega,
        fech_limite,
        regional,
        ccosto,
        estado
    FROM cajas_transito
    WHERE $where
    ORDER BY empresa, fech_entrega
");

$rows = $mydbLlamadas->loadResultList();

/* CABECERAS CSV */
$filename = "cajas_transito_" . date("Ymd_Hms") . ".csv";

header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

/* Salida */
$output = fopen("php://output", "w");

/* BOM para Excel (acentos correctos) */
fputs($output, "\xEF\xBB\xBF");

/* Encabezados */
fputcsv($output, array(
    'Empresa',
    'Solicitado por',
    'ID Caja',
    'Fecha Entrega',
    'Fecha Límite',
    'Regional',
    'Centro de Costo',
    'Estado'
), ';');

/* Datos */
if ($rows) {
    foreach ($rows as $r) {
        fputcsv($output, array(
            $r->empresa,
            $r->sol_por,
            $r->id_caja,
            $r->fech_entrega,
            $r->fech_limite,
            $r->regional,
            $r->ccosto,
            $r->estado
        ), ';');
    }
}

fclose($output);
exit;
