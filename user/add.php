<?php
if (!isset($_SESSION['ADMIN_USERID'])) {
  redirect(web_root . "admin/index.php");
}

$autonum = new Autonumber();
$res = $autonum->set_autonumber('userid');
?>

<div class="col-lg-12">
  <h1 class="page-header">Añadir Nuevo Usuario</h1>
</div>

<form class="form-horizontal span6" action="controller.php?action=add" method="POST">

  <!-- USER ID -->
  <input type="hidden" name="user_id" value="<?php echo $res->AUTO; ?>">

  <!-- NOMBRE -->
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label">Nombre:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" name="U_NAME" type="text" placeholder="Nombre Completo" required>
      </div>
    </div>
  </div>

  <!-- USUARIO -->
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label">Nombre de Usuario:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" name="U_USERNAME" type="text" placeholder="Usuario" required>
      </div>
    </div>
  </div>

  <!-- PASSWORD -->
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label">Contraseña:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" name="U_PASS" type="password" minlength="3" placeholder="Contraseña"
          required>
      </div>
    </div>
  </div>

  <!-- ROL -->
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label">Rol:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" name="U_ROLE" required>
          <option value="">-- Seleccione --</option>
          <option value="Administrador">Administrador</option>
          <option value="Personal">Personal</option>
        </select>
      </div>
    </div>
  </div>

  <!-- REGIONAL -->
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label">Regional:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" name="U_REGIONAL" required>
          <option value="">-- Seleccione Regional --</option>
          <option value="La Paz">La Paz</option>
          <option value="Santa Cruz">Santa Cruz</option>
        </select>
      </div>
    </div>
  </div>

  <!-- BOTONES -->
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label"></label>
      <div class="col-md-8">
        <button class="btn btn-primary btn-md" name="save" type="submit">
          <span class="fa fa-save fw-fa"></span> Guardar
        </button>

        <a href="index.php" class="btn btn-default">
          <span class="glyphicon glyphicon-arrow-left"></span>
          <strong> Regresar</strong>
        </a>
      </div>
    </div>
  </div>

</form>