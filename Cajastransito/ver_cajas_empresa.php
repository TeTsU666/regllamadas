<?php
require_once("../include/initialize.php");
$empresa = isset($_GET['empresa']) ? $_GET['empresa'] : '';
?>

<style>
    .estado-container {
        display: flex;
        gap: 5px;
        align-items: center;
    }

    .estado-select {
        padding: 2px;
        font-size: 12px;
        width: 120px;
        height: 28px;
    }

    .btn-guardar {
        padding: 3px 10px;
        font-size: 12px;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Empresa: <?php echo htmlspecialchars($empresa); ?></h1>
    </div>
</div>

<table id="dash-table" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>ID Caja</th>
            <th>Fecha Límite</th>
            <th>Centro Costo</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($empresa)) {
            $empresaEsc = $mydbLlamadas->escape_value($empresa);
            $mydbLlamadas->setQuery("SELECT id_caja, fech_limite, ccosto, estado FROM cajas_transito WHERE empresa = '{$empresaEsc}' AND estado = 'EN TRANSITO'");
            $rows = $mydbLlamadas->loadResultList();
            $i = 1;
            foreach ($rows as $row) {
                $f = ($row->fech_limite) ? date('d/m/Y', strtotime($row->fech_limite)) : '-';
                echo "<tr data-id='{$row->id_caja}'>
                    <td>{$i}</td>
                    <td>{$row->id_caja}</td>
                    <td>{$f}</td>
                    <td>{$row->ccosto}</td>
                    <td>
                        <div class='estado-container'>
                            <select class='form-control estado-select'>
                                <option value='EN TRANSITO' selected>EN TRANSITO</option>
                                <option value='EN CUSTODIA'>EN CUSTODIA</option>
                            </select>
                            <button class='btn btn-success btn-sm btn-guardar'>Guardar</button>
                        </div>
                    </td>
                </tr>";
                $i++;
            }
        }
        ?>
    </tbody>
</table>

<script>
    var checkLibs = setInterval(function () {
        // Verificamos que jQuery y el plugin DataTable estén cargados
        if (window.jQuery && $.fn.DataTable) {
            clearInterval(checkLibs);

            var myTable;

            // Comprobamos si la tabla ya ha sido inicializada por otro script del sistema
            if ($.fn.dataTable.isDataTable('#dash-table')) {
                // Si ya existe, recuperamos la instancia
                myTable = $('#dash-table').DataTable();
            } else {
                // Si no existe, la inicializamos nosotros
                myTable = $('#dash-table').DataTable({
                    "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json" }
                });
            }

            // Usamos delegación de eventos con .on('click', ...) para que funcione 
            // incluso si cambias de página en el DataTable
            $('#dash-table').on('click', '.btn-guardar', function (e) {
                e.preventDefault();

                var btn = $(this);
                var row = btn.closest('tr');
                var id_caja = row.data('id');
                var estado = row.find('.estado-select').val();

                if (estado === 'EN CUSTODIA') {
                    if (!confirm("¿Confirma que la caja pasará a CUSTODIA? Se quitará de esta lista.")) return;
                }

                btn.prop('disabled', true).text('...');

                $.ajax({
                    url: 'actualizar_estado.php',
                    type: 'POST',
                    data: { id_caja: id_caja, estado: estado },
                    success: function (respuesta) {
                        if (respuesta.indexOf("EXITO") !== -1) {
                            if (estado === 'EN CUSTODIA') {
                                // Efecto visual: fila en rojo suave antes de desaparecer
                                row.css("background-color", "#f2dede");
                                row.fadeOut(600, function () {
                                    // Eliminamos de la instancia de DataTable para que los contadores se actualicen
                                    myTable.row(row).remove().draw(false);
                                });
                            } else {
                                alert("Estado actualizado.");
                                btn.prop('disabled', false).text('Guardar');
                            }
                        } else {
                            alert("Servidor dice: " + respuesta);
                            btn.prop('disabled', false).text('Guardar');
                        }
                    },
                    error: function () {
                        alert("Error crítico: No se pudo contactar con actualizar_estado.php");
                        btn.prop('disabled', false).text('Guardar');
                    }
                });
            });
        }
    }, 500);
</script>