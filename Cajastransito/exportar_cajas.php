<?php
session_start();

require_once("../include/config.php");
require_once("../include/database.php");

/* Validar sesión */
if (!isset($_SESSION['ADMIN_USERID'])) {
    header("Location: " . web_root . "admin/index.php");
    exit();
}

/* Obtener empresas */
$mydbLlamadas->setQuery("
    SELECT DISTINCT empresa 
    FROM cajas_transito
    ORDER BY empresa
");
$empresas = $mydbLlamadas->loadResultList();
?>

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            <i class="fa fa-file-excel"></i> Exportar Cajas a Excel
            <a href="index.php?view=list" class="btn btn-secondary btn-sm pull-right">
                <i class="fa fa-arrow-left"></i> Volver
            </a>
        </h1>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <div class="panel panel-success">

            <div class="panel-heading">
                <strong>Filtros de Exportación</strong>
            </div>

            <div class="panel-body">
                <form method="post" action="generar_excel_cajas.php">

                    <!-- EMPRESA -->
                    <div class="form-group">
                        <label>Empresa</label>
                        <select name="empresa" class="form-control" required>
                            <option value="TODAS">-- TODAS --</option>
                            <?php
                            if (!empty($empresas)) {
                                foreach ($empresas as $e) {
                                    echo "<option value=\"" . htmlspecialchars($e->empresa) . "\">"
                                        . htmlspecialchars($e->empresa) .
                                        "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <!-- ESTADO -->
                    <div class="form-group">
                        <label>Estado</label>
                        <select name="estado" class="form-control" required>
                            <option value="EN TRANSITO">EN TRANSITO</option>
                            <option value="EN CUSTODIA">EN CUSTODIA</option>
                        </select>
                    </div>

                    <!-- FECHA INICIO -->
                    <div class="form-group">
                        <label>Fecha Inicio (Fech. Entrega)</label>
                        <input type="date" name="fecha_inicio" class="form-control" required>
                    </div>

                    <!-- FECHA FIN -->
                    <div class="form-group">
                        <label>Fecha Fin (Fech. Entrega)</label>
                        <input type="date" name="fecha_fin" class="form-control" required>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-download"></i> Generar Excel
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>