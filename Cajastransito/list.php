<?php
if (!isset($_SESSION['ADMIN_USERID'])) {
  redirect(web_root . "admin/index.php");
}
?>

<style>
  .table {
    white-space: nowrap;
    font-size: 12px;
  }

  .badge-count {
    font-size: 0.9em;
    padding: 5px 10px;
  }

  .btn-ver {
    font-size: 0.85em;
    padding: 3px 8px;
  }
</style>

<section class="content">
  <div class="container-fluid">

    <div class="row">
      <div class="col-12">
        <div class="card">

          <!-- CABECERA -->
          <div class="card-header">
            <h3 class="card-title">
              <i class="fa fa-boxes"></i>
              Cajas en Tránsito - Empresas
            </h3>

            <div class="card-tools">

              <!-- IMPORTAR EXCEL -->
              <a href="index.php?view=importar_cajas" class="btn btn-success btn-sm">
                <i class="fa fa-file-excel"></i>
                Importar Excel
              </a>

              <!-- EXPORTAR EXCEL -->
              <a href="index.php?view=exportar_cajas" class="btn btn-primary btn-sm ml-2">
                <i class="fa fa-download"></i>
                Exportar Excel
              </a>

            </div>
          </div>

          <!-- CUERPO -->
          <div class="card-body">
            <div class="table-responsive">

              <table id="dash-table" class="table table-striped table-bordered table-hover mytbl">

                <thead>
                  <tr>
                    <th>#</th>
                    <th>Empresa</th>
                    <th>Cantidad de Cajas</th>
                    <th>Acción</th>
                  </tr>
                </thead>

                <tbody>
                  <?php
                  $mydbLlamadas->setQuery("
                    SELECT empresa, COUNT(*) AS total_cajas
                    FROM cajas_transito WHERE estado = 'EN TRANSITO'
                    GROUP BY empresa
                    ORDER BY empresa ASC
                  ");

                  $rows = $mydbLlamadas->loadResultList();
                  $i = 1;

                  if (!empty($rows)) {
                    foreach ($rows as $row) {

                      echo "<tr>
                        <td>{$i}</td>
                        <td><strong>{$row->empresa}</strong></td>
                        <td>
                          <span class='badge badge-primary badge-count'>
                            {$row->total_cajas}
                          </span>
                        </td>
                        <td align='center'>
                          <a href='index.php?view=ver_cajas&empresa=" . urlencode($row->empresa) . "'
                             class='btn btn-primary btn-sm btn-ver'>
                            <i class='fa fa-eye'></i> Ver
                          </a>
                        </td>
                      </tr>";

                      $i++;
                    }
                  } else {
                    echo "<tr>
                      <td colspan='4' class='text-center'>
                        No hay cajas en tránsito registradas
                      </td>
                    </tr>";
                  }
                  ?>
                </tbody>

              </table>

            </div>
          </div>

        </div>
      </div>
    </div>

  </div>
</section>

<!-- DATATABLE -->
<script>
  $(document).ready(function () {
    $('#dash-table').DataTable({
      "order": [],
      "pageLength": 10
    });
  });
</script>