<?php
if (!isset($_SESSION['ADMIN_USERID'])) {
  redirect(web_root . "login.php");
}
?>
<form class="form-horizontal span6" action="controller.php?action=add" method="POST" autocomplete="off">

  <div class="row">
    <div class="col-lg-12">
      <h1 class="page-header">Añadir Nuevo</h1>
    </div>

  </div>


  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="Fname">Primer Nombre:</label>

      <div class="col-md-8">
        <input class="form-control input-sm" id="Fname" name="Fname" placeholder="Primer Nombre" type="text" value=""
          autocomplete="off">
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="Mname">Segundo Nombre:</label>

      <div class="col-md-8">
        <input class="form-control input-sm" id="Mname" name="Mname" placeholder="Segundo Nombre" type="text" value=""
          autocomplete="off">
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="Lname">Apellido:</label>

      <div class="col-md-8">
        <input class="form-control input-sm" id="Lname" name="Lname" placeholder="Apellido" type="text" value=""
          autocomplete="off">
      </div>
    </div>
  </div>



  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="F_Address">Dirección:</label>
      <div class="col-md-8">
        <textarea class="form-control input-sm" id="F_Address" name="F_Address" placeholder="Dirección 1" type="text"
          value="" onkeyup="javascript:capitalize(this.id, this.value);" autocomplete="off"></textarea>

      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="Sex">Sexo:</label>

      <div class="col-md-8">
        <select class="form-control input-sm" id="Sex" name="Sex">
          <option>Masculino</option>
          <option>Femenino</option>
        </select>
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="Age">Edad:</label>

      <div class="col-md-8">
        <input class="form-control input-sm" id="Age" name="Age" placeholder="Edad" type="number" min="2" max="100"
          value="" autocomplete="off">
      </div>
    </div>
  </div>


  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="ContactNo">No. de contacto:</label>

      <div class="col-md-8">
        <input class="form-control input-sm" id="ContactNo" name="ContactNo" placeholder="No. de contacto" type="text"
          value="" autocomplete="none">
      </div>
    </div>
  </div>


  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="idno"></label>

      <div class="col-md-8">
        <button class="btn btn-primary btn-md" name="save" type="submit"><span class="fa fa-save fw-fa"></span>
          Guardar</button>
        <a href="index.php" class="btn btn-default"><span
            class="glyphicon glyphicon-arrow-left"></span>&nbsp;<strong>Regresar</strong></a>
      </div>
    </div>
  </div>


</form>