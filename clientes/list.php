<?php
if (!isset($_SESSION['ADMIN_USERID'])) {
	redirect(web_root . "login.php");
}
?>

<div class="row">
	<div class="col-lg-12">
		<h1 class="page-header">
			<a href="index.php?view=add" class="btn btn-primary btn-md">
				<i class="fa fa-plus-circle fw-fa"></i> Añadir contacto
			</a>
		</h1>
	</div>
</div>

<form action="controller.php?action=delete" method="POST">
	<div class="table-responsive">

		<table id="dash-table" class="table table-striped table-bordered table-hover" style="font-size:12px"
			cellspacing="0">

			<thead>
				<tr>
					<th>ID</th>
					<th>Usuario</th>
					<th>Empresa</th>
					<th>Contacto</th>
					<th>Número</th>
					<th>Regional</th>
					<th width="8%" align="center">Acción</th>
				</tr>
			</thead>

			<tbody>
				<?php
				// 🔹 CONSULTA A BD LLAMADAS
				$mydbLlamadas->setQuery("
            SELECT id, UserID, Empresa, Contacto, Numero, Regional
            FROM contactos
            ORDER BY Empresa ASC
        ");

				$cur = $mydbLlamadas->loadResultList();

				foreach ($cur as $row) {
					echo '<tr>';
					echo '<td>' . $row->id . '</td>';
					echo '<td>' . $row->UserID . '</td>';
					echo '<td>' . $row->Empresa . '</td>';
					echo '<td>' . $row->Contacto . '</td>';
					echo '<td>' . $row->Numero . '</td>';
					echo '<td>' . $row->Regional . '</td>';

					echo '<td align="center">
                    <a title="Editar"
                       href="index.php?view=edit&id=' . $row->id . '"
                       class="btn btn-primary btn-xs">
                       <span class="fa fa-edit fw-fa"></span>
                    </a>
                  </td>';

					echo '</tr>';
				}
				?>
			</tbody>

		</table>
	</div>
</form>