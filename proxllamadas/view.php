<?php
if (!isset($_SESSION['ADMIN_USERID'])) {
	redirect(web_root . "login.php");
}

$sql = "SELECT * FROM tblpatients WHERE PatientID=" . $_GET['id'];
$mydb->setQuery($sql);
$res = $mydb->loadSingleResult();

$Patients = $res->Lname . ', ' . $res->Fname . ' ' . $res->Mname;
?>
<style type="text/css">
	.table-client {
		width: 100%;
	}

	.table-client tr td {
		border-bottom: 1px solid #ddd;
		padding: 10px 0px 0px 0px;
	}
</style>
<div class="col-md-12">
	<table class="table-client">
		<tr>
			<td>Nombre del Paciente</td>
			<td> <?php echo $res->Lname . ', ' . $res->Fname . ' ' . $res->Mname; ?></td>

			<td>Sexo</td>
			<td><?php echo $res->Sex; ?></td>
		</tr>
		<tr>
			<td>Edad</td>
			<td><?php echo $res->Age; ?></td>

			<td>Teléfono #</td>
			<td><?php echo $res->ContactNo; ?></td>

		</tr>
		<tr>
			<td>Direccion</td>
			<td colspan="3"> <?php echo $res->F_Address; ?></td>
		</tr>
	</table>
</div>
<br />
<br />
<br />
<br />
<br />
<br />
<div class="row">
	<div class="col-lg-12">
		<h1 class="page-header">Historia del Paciente</h1>
	</div>
	<!-- /.col-lg-12 -->
</div>
<form action="controller.php?action=delete" Method="POST">
	<div class="table-responsive">
		<table id="dash-table" class="table table-striped table-bordered table-hover" style="font-size:12px"
			cellspacing="0">

			<thead>
				<tr>
					<th>Fecha</th>
					<th>Servicio</th>
					<th>Precio</th>
					<th>Cantidad</th>
					<th>Total</th>
					<th>Comentarios</th>
					<!-- <th width="5%" align="center">Action</th> -->
				</tr>
			</thead>
			<tbody>
				<?php
				// SELECT `InvoiceID`, `InvoiceNo`, `SKU`, `Services`, `Price`, `QTY`, `SubTotal`, `Remarks`, `UserID`, `Class` FROM `tblinvoice` WHERE 1
				$mydb->setQuery("SELECT * FROM `tblinvoice` i,`tblpayments` p WHERE i.`InvoiceNo`=p.`InvoiceNo` AND Patients='{$Patients}'");
				$cur = $mydb->loadResultList();
				foreach ($cur as $result) {
					echo '<tr>';
					// `Fullname`, `CompanyName`, `F_Address`, `S_Address`, `ContactNo`
					echo '<td>' . $result->InvoiceDate . '</td>';
					echo '<td>' . $result->Services . '</td>';
					echo '<td>' . $result->Price . '</td>';
					echo '<td>' . $result->QTY . '</td>';
					echo '<td>' . $result->SubTotal . '</td>';
					echo '<td>' . $result->Remarks . '</td>';
					// echo '<td align="center"> 
					// <a title="View" href="index.php?view=edit&id='.$result->InvoiceID.'" class="btn btn-primary btn-md  ">  <span class="fa fa-info fw-fa"> View Records</a>
					// <a title="Edit" href="index.php?view=edit&id='.$result->InvoiceID.'" class="btn btn-primary btn-md  ">  <span class="fa fa-edit fw-fa"></a>
					//      <a title="Delete" href="controller.php?action=delete&id='.$result->InvoiceID.'" class="btn btn-danger btn-md  ">  <span class="fa  fa-trash fw-fa "></a></td>';
				
					echo '</tr>';
				}
				?>
			</tbody>

		</table>

</form>
<style type="text/css">
	.teeth-chart {
		margin-top: 30px;
	}

	.teeth-chart a {
		text-align: center;
		padding: 5px;
	}

	.number {
		font-size: 20px;
		margin-left: -30px;
		margin-top: 0px;
		position: absolute;
		font-weight: bold;
		color: red;
	}
</style>