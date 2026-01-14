<?php 
 if(!isset($_SESSION['ADMIN_USERID'])){
    redirect(web_root."admin/index.php");
   }

  $autonum = New Autonumber();
  $res = $autonum->set_autonumber('SKU');

 ?> 
<!-- // SELECT `SKU`, `ProductName`, `Description`, `OriginalPrice`, `MarkupPrice`, `Unit`, `SuplierID` FROM `tblproduct` WHERE 1 -->

           <div class="center wow fadeInDown">
                 <h2 class="page-header">Añadir llamada</h2> 
            </div> 
 
                  <form class="form-horizontal span6  wow fadeInDown" action="controller.php?action=add" method="POST" enctype="multipart/form-data" autocomplete="off" onsubmit="return validate_fields()">

                      <div class="form-group">
                      <div class="col-md-8">
                        <label class="col-md-4 control-label" for=
                        "SKU">IDLlamada:</label>

                        <div class="col-md-8">
                          
                           <input class="form-control input-sm" id="SKU" name="SKU" placeholder=
                              "IDLlamada" type="text" value="<?php echo $res->AUTO;?>"  readonly="true" >
                        </div>
                      </div>
                    </div>
                    
                     <div class="form-group">
                      <div class="col-md-8">
                        <label class="col-md-4 control-label" for=
                        "ToothNumber">Responsable:</label>

                        <div class="col-md-8">
                          
                           <input class="form-control input-sm" id="ToothNumber" name="ToothNumber" placeholder=
                              "Responsable" type="text" value="">
                        </div>
                      </div>
                    </div>
        
                     <div class="form-group">
                      <div class="col-md-8">
                        <label class="col-md-4 control-label" for=
                        "Services">Empresa:</label>

                        <div class="col-md-8">
                          
                           <input class="form-control input-sm" id="Services" name="Services" placeholder=
                              "Nombre de la Empresa" type="text" value="" >
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <div class="col-md-8">
                        <label class="col-md-4 control-label" for=
                        "Description">No Contacto:</label>

                        <div class="col-md-8"> 
                          <textarea  class="form-control input-sm" id="Description" name="Description" placeholder=
                              "78945612"  ></textarea> 
                          </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <div class="col-md-8">
                        <label class="col-md-4 control-label" for=
                        "Description">Contacto:</label>

                        <div class="col-md-8"> 
                          <textarea  class="form-control input-sm" id="Description" name="Description" placeholder=
                              "Pepito Perez"  ></textarea> 
                          </div>
                      </div>
                    </div>
                <div class="form-group">
                      <div class="col-md-8">
                        <label class="col-md-4 control-label" for=
                        "Description">Observaciones:</label>

                        <div class="col-md-8"> 
                          <textarea  class="form-control input-sm" id="Description" name="Description" placeholder=
                              "Listado de Observaciones"  ></textarea> 
                          </div>
                      </div>
                    </div>

              <div class="form-group">
                      <div class="col-md-8">
                        <label class="col-md-4 control-label" for=
                        "OriginalPrice">Cant. Cajas:</label>

                        <div class="col-md-8">
                          
                          <input  class="form-control input-sm" id="OriginalPrice" name="OriginalPrice" placeholder=
                              "Cantidad de Cajas"  > 
                        </div>
                      </div>
                    </div> 
              <div class="form-group">
                      <div class="col-md-8">
                        <label class="col-md-4 control-label" for=
                        "OriginalPrice">Fecha Recojo:</label>

                        <div class="col-md-8">
                          
                          <input  class="form-control input-sm" id="OriginalPrice" name="OriginalPrice" placeholder=
                              "Fecha Recojo"  > 
                        </div>
                      </div>
                    </div> 
                                  <div class="form-group">
                      <div class="col-md-8">
                        <label class="col-md-4 control-label" for=
                        "OriginalPrice">Comentario:</label>

                        <div class="col-md-8">
                          
                          <input  class="form-control input-sm" id="OriginalPrice" name="OriginalPrice" placeholder=
                              "Comentario"  >
                        </div>
                      </div>
                    </div> 
                   <div class="form-group">
                    <div class="col-md-8">
                      <label class="col-md-4 control-label" for=
                      "idno"></label>  

                      <div class="col-md-8">
                         <button class="btn btn-primary btn-md" name="save" type="submit" ><span class="fa fa-save fw-fa"></span> Guardar</button>
                      <a href="index.php" class="btn btn-md btn-default"><span class="glyphicon glyphicon-arrow-left"></span>&nbsp;<strong>Regresar</strong></a>

                     </div>
                    </div>
                  </div> 
 

                  </form> 


           
 