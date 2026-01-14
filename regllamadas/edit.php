<?php
if (!isset($_SESSION['ADMIN_USERID'])) {
  redirect(web_root . "admin/index.php");
}


@$id = $_GET['id'];
if ($id == '') {
  redirect("index.php");
}


$product = new Services();
$res = $product->single_product($id);

?>


<div class="center wow fadeInDown">
  <h2 class="page-header">Modificar Llamada</h2>
</div>


<form class="form-horizontal span8  wow fadeInDown" action="controller.php?action=edit" method="POST"
  enctype="multipart/form-data">

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="SKU">ID llamada:</label>

      <div class="col-md-8">

        <input class="form-control input-sm" id="SKU" name="SKU" placeholder="ID de Servicio" type="text"
          value="<?php echo $res->SKU; ?>" readonly="true">
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="ToothNumber">Responsable:</label>

      <div class="col-md-8">
        <input name="deptid" type="hidden" value="">
        <input class="form-control input-sm" id="Services" name="Services" placeholder="Responsable" type="text"
          autocomplete="off" value="<?php echo $res->Services; ?>">
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="ToothNumber">Empresa:</label>

      <div class="col-md-8">
        <input name="deptid" type="hidden" value="">
        <input class="form-control input-sm" id="Services" name="Services" placeholder="Nombre del Servicio" type="text"
          autocomplete="off" value="<?php echo $res->Services; ?>">
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="ToothNumber">Cant. Cajas:</label>

      <div class="col-md-8">

        <input class="form-control input-sm" id="ToothNumber" name="ToothNumber" placeholder="Cantidad de Cajas"
          type="number" value="<?php echo $res->ToothNumber; ?>" min="1" max="1000">
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="Services">Contacto:</label>

      <div class="col-md-8">
        <input name="deptid" type="hidden" value="">
        <input class="form-control input-sm" id="Services" name="Services" placeholder="Nombre del Contacto" type="text"
          autocomplete="off" value="<?php echo $res->Services; ?>">
      </div>
    </div>
  </div>

  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="Description">Observaciones:</label>

      <div class="col-md-8">
        <textarea class="form-control input-sm" id="Description" name="Description"
          placeholder="Observaciones"><?php echo $res->Description; ?></textarea>
      </div>
    </div>
  </div>


  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="OriginalPrice">No Contacto:</label>

      <div class="col-md-4">

        <input class="form-control input-sm" id="OriginalPrice" name="OriginalPrice" placeholder="Cantidad"
          value="<?php echo $res->OriginalPrice; ?>">
      </div>

    </div>
  </div>
  <div class="col-md-8">
    <label class="col-md-4 control-label" for="Description">Fecha Recojo:</label>

    <div class="col-md-8">
      <textarea class="form-control input-sm" id="Description" name="Description"
        placeholder="Observaciones"><?php echo $res->Description; ?></textarea>
    </div>
  </div>
  </div>
  <div class="col-md-8">
    <label class="col-md-4 control-label" for="Description">Comentario:</label>

    <div class="col-md-8">
      <textarea class="form-control input-sm" id="Description" name="Description"
        placeholder="Comentario"><?php echo $res->Description; ?></textarea>
    </div>
  </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="idno"></label>

      <div class="col-md-8">
        <button class="btn btn-primary btn-md" name="save" type="submit"><span class="fa fa-save fw-fa"></span>
          Guardar</button>
        <a href="index.php" class="btn btn-md btn-default"><span
            class="glyphicon glyphicon-arrow-left"></span>&nbsp;<strong>Regresar</strong></a>
      </div>
    </div>
  </div>


</form>




<div class="modal fade" id="addbulkmodal" tabindex="-1" data-backdrop="static" data-keyboard="false">

</div>