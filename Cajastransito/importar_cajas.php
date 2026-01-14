<?php
// Evitar el warning de sesión duplicada
if (session_id() == '') {
    session_start();
}
require_once("../include/config.php");

// Incluir SOLO excel_reader2.php (más confiable)
require_once '../excel_reader/excel_reader2.php';

if (!isset($_SESSION['ADMIN_USERID'])) {
    header("Location: " . web_root . "admin/index.php");
    exit();
}

$mensaje = "";
$insertados = 0;
$errores = 0;
$duplicados = 0;
$detalles_errores = array();

if (isset($_POST['importar'])) {

    if (!empty($_FILES['archivo']['name'])) {

        $archivo = $_FILES['archivo']['tmp_name'];
        $extension = pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION);

        // Validar que sea un archivo Excel .xls
        if (strtolower($extension) != 'xls') {
            $mensaje = "❌ El archivo debe ser formato .xls (Excel 97-2003)<br>";
            $mensaje .= "<small>Si tienes .xlsx, ábrelo en Excel y guarda como: Archivo → Guardar Como → Tipo: Excel 97-2003 (.xls)</small>";
        } else {

            // Leer el archivo Excel usando excel_reader2
            $data = new Spreadsheet_Excel_Reader();
            $data->setOutputEncoding('UTF-8');
            $data->read($archivo);

            /*
             FORMATO EXCEL (Columnas 1-8):
             1 (A): empresa
             2 (B): sol_por
             3 (C): ccosto
             4 (D): id_caja
             5 (E): fech_entrega
             6 (F): fech_limite
             7 (G): regional
             8 (H): estado
            */

            // Verificar que exista la hoja
            if (!isset($data->sheets[0])) {
                $mensaje = "❌ No se pudo leer el archivo Excel";
            } else {
                $totalFilas = $data->sheets[0]['numRows'];
                $totalColumnas = $data->sheets[0]['numCols'];

                $detalles_errores[] = "INFO: Archivo tiene $totalFilas filas y $totalColumnas columnas detectadas";

                // Recorrer desde la fila 2 (saltar encabezados)
                for ($fila = 2; $fila <= $totalFilas; $fila++) {

                    // Leer cada columna (las columnas empiezan en 1)
                    $empresa = isset($data->sheets[0]['cells'][$fila][1]) ? trim($data->sheets[0]['cells'][$fila][1]) : '';
                    $sol_por = isset($data->sheets[0]['cells'][$fila][2]) ? trim($data->sheets[0]['cells'][$fila][2]) : '';
                    $ccosto = isset($data->sheets[0]['cells'][$fila][3]) ? trim($data->sheets[0]['cells'][$fila][3]) : '';
                    $id_caja = isset($data->sheets[0]['cells'][$fila][4]) ? trim($data->sheets[0]['cells'][$fila][4]) : '';
                    $fech_entrega = isset($data->sheets[0]['cells'][$fila][5]) ? trim($data->sheets[0]['cells'][$fila][5]) : '';
                    $fech_limite = isset($data->sheets[0]['cells'][$fila][6]) ? trim($data->sheets[0]['cells'][$fila][6]) : '';
                    $regional = isset($data->sheets[0]['cells'][$fila][7]) ? trim($data->sheets[0]['cells'][$fila][7]) : '';
                    $estado = isset($data->sheets[0]['cells'][$fila][8]) ? trim($data->sheets[0]['cells'][$fila][8]) : '';

                    // Validar campos obligatorios
                    if (
                        $empresa == "" || $sol_por == "" || $ccosto == "" || $id_caja == "" ||
                        $fech_entrega == "" || $fech_limite == "" ||
                        $regional == "" || $estado == ""
                    ) {
                        $errores++;
                        $detalles_errores[] = "Fila $fila: Campos vacíos - Empresa:[$empresa] SolPor:[$sol_por] CCosto:[$ccosto] IDCaja:[$id_caja] FEntrega:[$fech_entrega] FLimite:[$fech_limite] Regional:[$regional] Estado:[$estado]";
                        continue;
                    }

                    // Convertir fechas a formato SQL
                    $fech_entrega_sql = convertirFecha($fech_entrega);
                    $fech_limite_sql = convertirFecha($fech_limite);

                    if (!$fech_entrega_sql || !$fech_limite_sql) {
                        $errores++;
                        $detalles_errores[] = "Fila $fila: Error en formato de fecha - Entrega: [$fech_entrega] -> [$fech_entrega_sql], Límite: [$fech_limite] -> [$fech_limite_sql]";
                        continue;
                    }

                    // Escapar valores para SQL
                    $empresa = $mydbLlamadas->escape_value($empresa);
                    $sol_por = $mydbLlamadas->escape_value($sol_por);
                    $ccosto = $mydbLlamadas->escape_value($ccosto);
                    $id_caja = $mydbLlamadas->escape_value($id_caja);
                    $regional = $mydbLlamadas->escape_value($regional);
                    $estado = $mydbLlamadas->escape_value($estado);

                    // VALIDAR DUPLICADO DE ID_CAJA
                    $mydbLlamadas->setQuery("
                        SELECT id 
                        FROM cajas_transito 
                        WHERE id_caja = '$id_caja'
                        LIMIT 1
                    ");
                    $existe = $mydbLlamadas->loadSingleResult();

                    if ($existe) {
                        $duplicados++;
                        continue;
                    }

                    // INSERTAR REGISTRO
                    $sql = "
                        INSERT INTO cajas_transito
                            (empresa, sol_por, ccosto, id_caja, fech_entrega, fech_limite, regional, estado)
                        VALUES
                            (
                                '$empresa',
                                '$sol_por',
                                '$ccosto',
                                '$id_caja',
                                '$fech_entrega_sql',
                                '$fech_limite_sql',
                                '$regional',
                                '$estado'
                            )
                    ";

                    $mydbLlamadas->setQuery($sql);

                    if ($mydbLlamadas->executeQuery()) {
                        $insertados++;
                    } else {
                        $errores++;
                        $detalles_errores[] = "Fila $fila: Error al insertar en la base de datos";
                    }
                }

                $mensaje = "Importación finalizada:<br>
                            ✔ Insertados: $insertados<br>
                            ⚠ Duplicados (id_caja): $duplicados<br>
                            ❌ Errores: $errores";

                // Mostrar primeros 15 errores para debug
                if (count($detalles_errores) > 0) {
                    $mensaje .= "<br><br><strong>Detalles (primeros 15):</strong><br>";
                    $mensaje .= "<small>";
                    for ($i = 0; $i < min(15, count($detalles_errores)); $i++) {
                        $mensaje .= "- " . $detalles_errores[$i] . "<br>";
                    }
                    $mensaje .= "</small>";
                }
            }
        }

    } else {
        $mensaje = "Debe seleccionar un archivo Excel.";
    }
}

/**
 * Función para convertir fechas de Excel a formato SQL
 * Compatible con PHP 5.2
 */
function convertirFecha($fecha)
{
    // Si es un número (formato serial de Excel)
    if (is_numeric($fecha)) {
        // Convertir serial de Excel a timestamp Unix
        $timestamp = ($fecha - 25569) * 86400;
        return date('Y-m-d', $timestamp);
    }

    // Si es una fecha en formato texto (dd/mm/yyyy o similar)
    if (preg_match('/(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{2,4})/', $fecha, $matches)) {
        $dia = $matches[1];
        $mes = $matches[2];
        $anio = $matches[3];

        // Convertir año de 2 dígitos a 4
        if (strlen($anio) == 2) {
            $anio = '20' . $anio;
        }

        return sprintf('%04d-%02d-%02d', $anio, $mes, $dia);
    }

    // Si ya viene en formato Y-m-d
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
        return $fecha;
    }

    return false;
}
?>

<section class="content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa fa-file-excel"></i>
                            Importar Cajas en Tránsito (Excel)
                        </h3>
                    </div>

                    <form method="post" enctype="multipart/form-data">

                        <div class="card-body">

                            <?php if ($mensaje != "") { ?>
                                <div class="alert alert-info">
                                    <?php echo $mensaje; ?>
                                </div>
                            <?php } ?>

                            <div class="form-group">
                                <label>Archivo Excel (.xls)</label>
                                <input type="file" name="archivo" class="form-control" accept=".xls" required>
                            </div>

                            <div class="alert alert-danger">
                                <strong>⚠️ MUY IMPORTANTE:</strong><br>
                                <strong>Solo se aceptan archivos .XLS (Excel 97-2003)</strong><br><br>

                                <strong>Si tienes un archivo .XLSX, conviértelo así:</strong><br>
                                1. Abre tu archivo en Excel<br>
                                2. Ve a: <strong>Archivo → Guardar Como</strong><br>
                                3. En "Tipo": Selecciona <strong>"Excel 97-2003 (.xls)"</strong><br>
                                4. Guarda el archivo<br>
                                5. Sube ese archivo .xls aquí<br>
                            </div>

                            <div class="alert alert-warning">
                                <strong>Formato obligatorio (Columnas A-H):</strong><br>
                                <div style="overflow-x: auto;">
                                    <table class="table table-sm table-bordered mt-2">
                                        <thead>
                                            <tr>
                                                <th>Empresa</th>
                                                <th>Solicitado por</th>
                                                <th>Centro de Costo</th>
                                                <th>ID Caja</th>
                                                <th>Fecha Entrega</th>
                                                <th>Fecha Límite</th>
                                                <th>Regional</th>
                                                <th>Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>File Ardisa S.A.</td>
                                                <td>Israel Vera</td>
                                                <td>Sistemas</td>
                                                <td>123456</td>
                                                <td>01/01/2024</td>
                                                <td>31/01/2024</td>
                                                <td>La Paz</td>
                                                <td>En Transito</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <small><strong>Requisitos:</strong></small><br>
                                <small>• Primera fila: encabezados</small><br>
                                <small>• Datos desde fila 2</small><br>
                                <small>• Fechas: dd/mm/yyyy (ejemplo: 01/01/2024)</small><br>
                                <small>• Las 8 columnas son obligatorias</small><br>
                                <small>• Sin celdas vacías o combinadas</small>
                            </div>

                        </div>

                        <div class="card-footer text-center">
                            <button type="submit" name="importar" class="btn btn-success">
                                <i class="fa fa-upload"></i>
                                Importar Datos
                            </button>

                            <a href="index.php?view=list" class="btn btn-secondary ml-2">
                                Volver
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</section>