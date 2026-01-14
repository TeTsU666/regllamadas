<?php 
   if (!isset($_SESSION['ADMIN_USERID'])){
      redirect(web_root."login.php");
     }
     
  $PatientID = $_GET['id'];
  $client = New Patients();
  $res = $client->single_patient($PatientID);

?> 
 <form class="form-horizontal span6" action="controller.php?action=edit" method="POST">

       
        <div class="row">
         <div class="col-lg-12">
            <h1 class="page-header">Actualizar Cliente</h1>
          </div>
          <!-- /.col-lg-12 -->
       </div> 
 
<div class="form-group">
                    <div class="col-md-8">
                      <label class="col-md-4 control-label" for=
                      "Sex">Encargado:</label>
<div class="col-md-8">
                      <select class="form-control input-sm" id="Sex" name="Sex">
                <?php
                // Usar conexión existente ($conn) si está disponible, si no crear una nueva.
                $mysqli = null;
                if (isset($conn) && $conn instanceof mysqli) {
                  $mysqli = $conn;
                } else {
                  $mysqli = @new mysqli('localhost', 'root', '', 'db_dentalclinic');
                }

                if (!$mysqli || $mysqli->connect_errno) {
                  echo '<option value="">No se pudo conectar a la base de datos</option>';
                } else {
                  // Determinar columnas id/label de tblusers; preferir la columna 'fullname' para la etiqueta
                  $idField = null;
                  $labelField = null;

                  $colRes = $mysqli->query("SHOW COLUMNS FROM `tblusers`");
                  if ($colRes && $colRes->num_rows > 0) {
                    $cols = [];
                    $hasUsername = false;
                    while ($c = $colRes->fetch_assoc()) {
                      $cols[] = $c['Field'];
                      $fname = $c['Field'];
                      if (!$idField && preg_match('/(^|_)id$/i', $fname)) {
                        $idField = $fname;
                      }
                      if (strtolower($fname) === 'fullname') {
                        $hasUsername = true;
                      }
                    }

                    if ($hasUsername) {
                      $labelField = 'fullname';
                    } else {
                      // fallback heurístico si no existe 'fullname'
                      foreach ($cols as $fname) {
                        if (!$labelField && preg_match('/user|name|full|display/i', $fname)) {
                          $labelField = $fname;
                          break;
                        }
                      }
                    }

                    // Fallbacks finales
                    if (!$idField) {
                      $idField = $cols[0];
                    }
                    if (!$labelField) {
                      $labelField = (isset($cols[1]) ? $cols[1] : $cols[0]);
                    }
                    $colRes->free();

                    // Consultar usuarios usando las columnas determinadas
                    $idEsc = $mysqli->real_escape_string($idField);
                    $labEsc = $mysqli->real_escape_string($labelField);
                    $sql = "SELECT `$idEsc` AS val, `$labEsc` AS lab FROM `tblusers` ORDER BY `$labEsc`";
                    if ($r = $mysqli->query($sql)) {
                      if ($r->num_rows > 0) {
                        while ($row = $r->fetch_assoc()) {
                          $val = htmlspecialchars($row['val']);
                          $label = htmlspecialchars($row['lab']);
                          echo "<option value=\"{$val}\">{$label}</option>";
                        }
                      } else {
                        echo '<option value="">No hay usuarios</option>';
                      }
                      $r->free();
                    } else {
                      echo '<option value="">Error al consultar tblusers</option>';
                    }
                  } else {
                    echo '<option value="">Tabla "tblusers" no encontrada</option>';
                  }

                  // Cerrar conexión sólo si la abrimos aquí
                  if (!isset($conn) && $mysqli) {
                    $mysqli->close();
                  }
                }
                ?>
                </select>
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <div class="col-md-8">
                      <label class="col-md-4 control-label" for=
                      "Fname">Empresa:</label>

                      <div class="col-md-8">
                        <input type="hidden" name="PatientID" value="<?php echo $res->PatientID; ?>">
                         <input class="form-control input-sm" id="Fname" name="Fname" placeholder=
                            "FileArdisa S.A" type="text" value="<?php echo $res->Fname; ?>" autocomplete="off">
                      </div>
                    </div>
                  </div>

                     <div class="form-group">
                    <div class="col-md-8">
                      <label class="col-md-4 control-label" for=
                      "Mname">Contacto:</label>

                      <div class="col-md-8">
                         <input class="form-control input-sm" id="Mname" name="Mname" placeholder=
                            "Carlos" type="text" value="<?php echo $res->Mname; ?>" autocomplete="off">
                      </div>
                    </div>
                  </div>

                <!--     <div class="form-group">
                    <div class="col-md-8">
                      <label class="col-md-4 control-label" for=
                      "Lname">Apellidos:</label>

                      <div class="col-md-8">
                         <input class="form-control input-sm" id="Lname" name="Lname" placeholder=
                            "Vera" type="text" value="<?php echo $res->Lname; ?>" autocomplete="off">
                      </div>
                    </div>
                  </div>-->


              <!--    <div class="form-group">
                    <div class="col-md-8">
                      <label class="col-md-4 control-label" for=
                      "F_Address">Direccion:</label> 
                      <div class="col-md-8">
                        <textarea class="form-control input-sm" id="F_Address" name="F_Address" placeholder=
                            "Address" type="text" value=""  onkeyup="javascript:capitalize(this.id, this.value);" autocomplete="off"><?php echo $res->F_Address; ?></textarea>
                  
                      </div>
                    </div>
                  </div> -->

                   
                <!--  <div class="form-group">
                    <div class="col-md-8">
                      <label class="col-md-4 control-label" for=
                      "Age">Age:</label>

                      <div class="col-md-8">
                         <input class="form-control input-sm" id="Age" name="Age" placeholder=
                            "Age" type="text" min="2" max="100"  maxlength="2" value="<?php echo $res->Age; ?>" autocomplete="off">
                      </div>
                    </div>
                  </div> -->
                  
               <!-- <div class="form-group">
                    <div class="col-md-8">
                      <label class="col-md-4 control-label" for=
                      "BirthDate">Fecha de Nacimiento:</label>

                      <div class="col-md-8">
                         <div class="input-group date  " data-provide="datepicker" data-date="2012-12-21T15:25:00Z">
                            <input type="input" class="form-control input-sm date_picker date_inv" id="DateInvoiced" name="BirthDate" placeholder="mm/dd/yyyy"   autocomplete="off" required value="<?php echo date_format(date_create($res->BirthDate),'m/d/Y');?>" /> 
                            <span class="input-group-addon"><i class="fa fa-th"></i></span>
                          </div>
                      </div>
                    </div>
                  </div>-->

                    
                  <div class="form-group">
                    <div class="col-md-8">
                      <label class="col-md-4 control-label" for=
                      "ContactNo">No. Contacto:</label>

                      <div class="col-md-8">
                         <input class="form-control input-sm" id="ContactNo" name="ContactNo" placeholder=
                            "78945612" type="text" maxlength="11"  value="<?php echo $res->ContactNo; ?>" autocomplete="none">
                      </div>
                    </div>
                  </div>  


            
             <div class="form-group">
                    <div class="col-md-8">
                      <label class="col-md-4 control-label" for=
                      "idno"></label>

                      <div class="col-md-8"> 
                      <button class="btn btn-primary btn-md" name="save" type="submit" ><span class="fa fa-save fw-fa"></span> Guardar</button>
                    <a href="index.php" class="btn btn-default"><span class="glyphicon glyphicon-arrow-left"></span>&nbsp;<strong>Atras</strong></a> 
                      </div>
                    </div>
                  </div>

              
   
        </form>


<!-- <script type="text/javascript" src=" https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>  
  <script type="text/javascript">
    var map = null;
    var directionsDisplay = null;
    var directionsService = null;
    function initialize() {
        
      var input = document.getElementById('S_Address');
      var searchBox = new google.maps.places.SearchBox(input); 

       var input = document.getElementById('F_Address');
      var searchBox = new google.maps.places.SearchBox(input); 
    } 
    $(document).ready(function() {
        initialize();
    });
 
  </script>   
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTanm_xZQi4_RHeCAxerOqXN96NUwrbZU&libraries=places"> </script> -->
       