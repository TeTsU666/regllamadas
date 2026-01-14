<?php
if (!isset($_SESSION['ADMIN_USERID'])) {
  redirect(web_root . "admin/index.php");
}

?>

<script src="<?php echo web_root; ?>dist/js/jquery-1.11.1.min.js"></script>
<style type="text/css">




</style>
<!--  aca comentario -->
<style type="text/css">
  .card-body .chartContainer {
    width: 100%;
    height: 200px;
  }
</style>
<div class="row">
  <div class="col-lg-3 col-md-6 col-sm-6">
    <div class="card card-stats">
      <div class="card-header card-header-warning card-header-icon">
        <div class="card-icon">
          <i class="fa fa-users"></i>
        </div>
        <p class="card-category">Clientes</p>
        <h3 class="card-title">
          <?php
          $sql = "Select Count(*) as allmemeber From tblpatients";
          @$mydb->setQuery($sql);
          $p = @$mydb->loadSingleResult();
          echo @$p->allmemeber;
          ?>
        </h3>
      </div>
      <div class="card-footer">
        <div class="stats">
          <a href="<?php echo web_root; ?>clientes/index.php">
            <i class="fa fa-info"> </i> Ver todo</a>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6">
    <div class="card card-stats">
      <div class="card-header card-header-success card-header-icon">
        <div class="card-icon">
          <i class="fa fa-phone"></i>
        </div>
        <p class="card-category">Reg. Llamadas<br /></p>
        <h3 class="card-title">
          <?php
          $sql = "Select Count(*) as allmemeber From tblservices";
          @$mydb->setQuery($sql);
          $p = @$mydb->loadSingleResult();
          echo @$p->allmemeber;
          ?>
        </h3>
      </div>
      <div class="card-footer">
        <div class="stats">
          <a href="<?php echo web_root; ?>regllamadas/index.php">
            <i class="fa fa-info"> </i> Ver todo</a>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6">
    <div class="card card-stats">
      <div class="card-header card-header-info card-header-icon">
        <div class="card-icon">
          <i class="fa fa-calendar"></i>
        </div>
        <p class="card-category">Prox. Llamadas</p>
        <h3 class="card-title">
          <?php
          $sql = "Select Count(*) as allmemeber From events Where start_event >= NOW()";
          $mydb->setQuery($sql);
          $p = $mydb->loadSingleResult();
          echo $p->allmemeber;
          ?>
        </h3>
      </div>
      <div class="card-footer">
        <div class="stats">
          <a href="<?php echo web_root; ?>proxllamadas/index.php">
            <i class="fa fa-info"> </i> Ver todo</a>
        </div>
      </div>
    </div>
  </div>
</div>
<hr />
<!-- -->
<!-- -->
<div class="col-lg-3 col-md-6 col-sm-6">
  <div class="card card-stats">
    <div class="card-header card-header-danger card-header-icon">
      <div class="card-icon">
        <i class="fa fa-truck"></i>
      </div>
      <p class="card-category">Cajas en transito</p>
      <h3 class="card-title">
        <?php
        // Usar la conexión a la base de datos 'llamadas' y la tabla correcta
        $sql = "SELECT COUNT(*) as allmemeber FROM cajas_transito WHERE estado = 'EN TRANSITO'";
        @$mydbLlamadas->setQuery($sql);
        $p = @$mydbLlamadas->loadSingleResult();
        echo @$p->allmemeber;
        ?>
      </h3>
    </div>
    <div class="card-footer">
      <div class="stats">
        <a href="<?php echo web_root; ?>Cajastransito/index.php">
          <i class="fa fa-truck"> </i> Ver todo</a>
      </div>
    </div>
  </div>
</div>