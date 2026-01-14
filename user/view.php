<?php
// Verificación de sesión
if (!isset($_SESSION['ADMIN_USERID'])) {
  redirect(web_root . "admin/index.php");
}

// Acceso a la base de datos de llamadas
global $mydbLlamadas;

// Obtenemos el ID del usuario actual de la sesión
$USERID = $_SESSION['ADMIN_USERID'];

// Consultamos los datos directamente de la tabla usuarios en la BD llamadas
$mydbLlamadas->setQuery("SELECT * FROM usuarios WHERE UserID = '{$USERID}' LIMIT 1");
$singleuser = $mydbLlamadas->loadSingleResult();

// Si no encuentra al usuario, redirigir
if (!$singleuser) {
  redirect("index.php");
}
?>

<div class="container">
  <div class="panel-body inf-content">
    <div class="row">
      <div class="col-md-4">
        <a data-target="#myModal" data-toggle="modal" href="" title="Click aquí para cambiar la imagen.">
          <?php
          // Verificamos si existe la foto, si no ponemos una por defecto
          $fotoPath = !empty($singleuser->Picloc) ? web_root . $singleuser->Picloc : web_root . 'user/photos/default.png';
          ?>
          <img alt="Perfil" style="width:300px; height:300px;" title="Usuario"
            class="img-circle img-thumbnail isTooltip" src="<?php echo $fotoPath; ?>">
        </a>
      </div>

      <div class="col-md-8">
        <h1><strong>Perfil de Usuario</strong></h1><br>

        <form class="form-horizontal span6" action="controller.php?action=edit" method="POST">

          <input id="USERID" name="USERID" type="hidden" value="<?php echo $singleuser->UserID; ?>">

          <div class="form-group">
            <div class="col-md-8">
              <label class="col-md-4 control-label" for="U_NAME">Nombre:</label>
              <div class="col-md-8">
                <input class="form-control input-sm" id="U_NAME" name="U_NAME" placeholder="Nombre Completo" type="text"
                  value="<?php echo $singleuser->Nombre; ?>">
              </div>
            </div>
          </div>

          <div class="form-group">
            <div class="col-md-8">
              <label class="col-md-4 control-label" for="U_USERNAME">Nombre de Usuario:</label>
              <div class="col-md-8">
                <input class="form-control input-sm" id="U_USERNAME" name="U_USERNAME" placeholder="Username"
                  type="text" value="<?php echo $singleuser->Username; ?>">
              </div>
            </div>
          </div>

          <div class="form-group">
            <div class="col-md-8">
              <label class="col-md-4 control-label" for="U_PASS">Nueva Contraseña:</label>
              <div class="col-md-8">
                <input class="form-control input-sm" id="U_PASS" name="U_PASS"
                  placeholder="Dejar vacío para mantener actual" type="password" value="">
              </div>
            </div>
          </div>

          <div class="form-group">
            <div class="col-md-8">
              <label class="col-md-4 control-label" for="U_ROLE">Rol:</label>
              <div class="col-md-8">
                <select class="form-control input-sm" name="U_ROLE" id="U_ROLE">
                  <option value="Administrador" <?php echo ($singleuser->Rol == 'Administrador') ? 'selected' : ''; ?>>
                    Administrador</option>
                  <option value="Personal" <?php echo ($singleuser->Rol == 'Personal') ? 'selected' : ''; ?>>Personal
                  </option>
                </select>
              </div>
            </div>
          </div>
          <!-- Regional -->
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
          <!-- Boton Guardar Cambios -->
          <div class="form-group">
            <div class="col-md-8">
              <label class="col-md-4 control-label"></label>
              <div class="col-md-8">
                <button class="btn btn-primary" name="save" type="submit">
                  <span class="fa fa-save fw-fa"></span> Guardar Cambios
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="myModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button class="close" data-dismiss="modal" type="button">×</button>
        <h4 class="modal-title" id="myModalLabel">Elegir Nueva Imagen</h4>
      </div>

      <form action="controller.php?action=photos&id=<?php echo $singleuser->UserID; ?>" enctype="multipart/form-data"
        method="post">
        <div class="modal-body">
          <div class="form-group">
            <div class="rows">
              <div class="col-md-12">
                <div class="col-md-8">
                  <input name="MAX_FILE_SIZE" type="hidden" value="1000000">
                  <input id="photo" name="photo" type="file" required>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-default" data-dismiss="modal">Cerrar</button>
          <button class="btn btn-primary" name="savephoto" type="submit">Subir Foto</button>
        </div>
      </form>
    </div>
  </div>
</div>