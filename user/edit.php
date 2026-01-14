<?php
if (!isset($_SESSION['ADMIN_USERID'])) {
  redirect(web_root . "admin/index.php");
}

if (!isset($_GET['id'])) {
  redirect("index.php");
}

global $mydbLlamadas;

$id = (int) $_GET['id'];

$mydbLlamadas->setQuery("
    SELECT *
    FROM usuarios
    WHERE UserID = {$id}
    LIMIT 1
");

$singleuser = $mydbLlamadas->loadSingleResult();

if (!$singleuser) {
  message("Usuario no encontrado", "error");
  redirect("index.php");
}
?>

<form class="form-horizontal span6" action="controller.php?action=edit" method="POST">

  <input type="hidden" name="USERID" value="<?php echo $singleuser->UserID; ?>">

  <div class="form-group">
    <label class="col-md-4 control-label">Nombre:</label>
    <div class="col-md-8">
      <input class="form-control input-sm" name="U_NAME" value="<?php echo $singleuser->Nombre; ?>">
    </div>
  </div>

  <div class="form-group">
    <label class="col-md-4 control-label">Usuario:</label>
    <div class="col-md-8">
      <input class="form-control input-sm" name="U_USERNAME" value="<?php echo $singleuser->Username; ?>">
    </div>
  </div>

  <div class="form-group">
    <label class="col-md-4 control-label">Contraseña:</label>
    <div class="col-md-8">
      <input class="form-control input-sm" name="U_PASS" type="password" placeholder="Dejar vacío para no cambiar">
    </div>
  </div>

  <div class="form-group">
    <label class="col-md-4 control-label">Rol:</label>
    <div class="col-md-8">
      <select class="form-control input-sm" name="U_ROLE">
        <option value="Administrador" <?php echo ($singleuser->Rol == 'Administrador') ? 'selected' : ''; ?>>Administrador
        </option>
        <option value="Personal" <?php echo ($singleuser->Rol == 'Personal') ? 'selected' : ''; ?>>Personal</option>
      </select>
    </div>
  </div>

  <div class="form-group">
    <label class="col-md-4 control-label">Regional:</label>
    <div class="col-md-8">
      <select class="form-control input-sm" name="U_REGIONAL">
        <option value="La Paz" <?php echo ($singleuser->Regional == 'La Paz') ? 'selected' : ''; ?>>La Paz</option>
        <option value="Santa Cruz" <?php echo ($singleuser->Regional == 'Santa Cruz') ? 'selected' : ''; ?>>Santa Cruz
        </option>
      </select>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-offset-4 col-md-8">
      <button class="btn btn-primary" name="save">
        <span class="fa fa-save"></span> Guardar
      </button>
      <a href="index.php" class="btn btn-default">Regresar</a>
    </div>
  </div>

</form>