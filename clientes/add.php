<?php
if (!isset($_SESSION['ADMIN_USERID'])) {
  redirect(web_root . "login.php");
}

/* =====================================================
   1. ENCARGADOS (BD LLAMADAS → usuarios, Rol = Personal)
===================================================== */
$mydbLlamadas->setQuery("
    SELECT UserID, Nombre
    FROM usuarios
    WHERE Rol = 'Personal'
    ORDER BY Nombre ASC
");
$encargados = $mydbLlamadas->loadResultList();

/* =====================================================
   2. EMPRESAS (SQL SERVER AZURE → FILES.dbo.Empresas)
===================================================== */
$empresas = array();

/*
 * ⚠️ Se asume que en config.php tienes algo como:
 *   $sqlsrv_server
 *   $sqlsrv_database
 *   $sqlsrv_user
 *   $sqlsrv_password
 */

$sqlsrvConn = sqlsrv_connect(
  $sqlsrv_server,
  array(
    "Database" => $sqlsrv_database,
    "UID" => $sqlsrv_user,
    "PWD" => $sqlsrv_password,
    "CharacterSet" => "UTF-8"
  )
);

if ($sqlsrvConn) {

  $sql = "
        SELECT NOM_EMPRESA, id_ciudad
        FROM Empresas
        WHERE estado = 1
          AND id_ciudad IN (9,17)
        ORDER BY NOM_EMPRESA
    ";

  $stmt = sqlsrv_query($sqlsrvConn, $sql);

  if ($stmt) {
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {

      $regional = '';
      if ($row['id_ciudad'] == 17) {
        $regional = 'LA PAZ';
      } elseif ($row['id_ciudad'] == 9) {
        $regional = 'SANTA CRUZ';
      }

      $empresas[] = array(
        'empresa' => $row['NOM_EMPRESA'],
        'regional' => $regional
      );
    }
    sqlsrv_free_stmt($stmt);
  }

  sqlsrv_close($sqlsrvConn);
}
?>

<form class="form-horizontal span6" action="controller.php?action=add" method="POST" autocomplete="off">

  <div class="row">
    <div class="col-lg-12">
      <h1 class="page-header">Adicionar nuevo contacto</h1>
    </div>
  </div>

  <!-- ================= ENCARGADO ================= -->
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label">Encargado:</label>
      <div class="col-md-8">
        <select name="UserID" class="form-control input-sm" required>
          <option value="">-- Seleccione --</option>
          <?php foreach ($encargados as $e) { ?>
            <option value="<?php echo $e->id; ?>">
              <?php echo htmlspecialchars($e->Nombre); ?>
            </option>
          <?php } ?>
        </select>
      </div>
    </div>
  </div>

  <!-- ================= EMPRESA ================= -->
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label">Empresa:</label>
      <div class="col-md-8">
        <select name="Empresa" class="form-control input-sm" id="empresa" required onchange="setRegional(this)">
          <option value="">-- Seleccione empresa --</option>
          <?php foreach ($empresas as $emp) { ?>
            <option value="<?php echo htmlspecialchars($emp['empresa']); ?>"
              data-regional="<?php echo $emp['regional']; ?>">
              <?php echo htmlspecialchars($emp['empresa']); ?>
            </option>
          <?php } ?>
        </select>
      </div>
    </div>
  </div>

  <!-- ================= REGIONAL ================= -->
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label">Regional:</label>
      <div class="col-md-8">
        <input type="text" name="Regional" id="regional" class="form-control input-sm" readonly>
      </div>
    </div>
  </div>

  <!-- ================= CONTACTO ================= -->
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label">Contacto:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" name="Contacto" type="text" required placeholder="Nombre del contacto">
      </div>
    </div>
  </div>

  <!-- ================= NÚMERO ================= -->
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label">Número:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" name="Numero" type="text" required maxlength="11" placeholder="78945612">
      </div>
    </div>
  </div>

  <!-- ================= BOTONES ================= -->
  <div class="form-group">
    <div class="col-md-8">
      <div class="col-md-offset-4 col-md-8">
        <button class="btn btn-primary btn-md" type="submit">
          <span class="fa fa-save fw-fa"></span> Guardar
        </button>
        <a href="index.php" class="btn btn-default">
          <span class="glyphicon glyphicon-arrow-left"></span> Atrás
        </a>
      </div>
    </div>
  </div>

</form>

<script>
  function setRegional(sel) {
    var regional = sel.options[sel.selectedIndex].getAttribute('data-regional');
    document.getElementById('regional').value = regional ? regional : '';
  }
</script>