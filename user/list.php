<?php
if (!isset($_SESSION['ADMIN_USERID'])) {
	redirect(web_root . "admin/index.php");
}
?>

<div class="col-lg">
	<h1 class="page-header">
		Lista de Usuarios
		<a href="index.php?view=add" class="btn btn-primary btn-md">
			<i class="fa fa-plus-circle fw-fa"></i> Agregar Usuario
		</a>
	</h1>
</div>

<div class="col-lg-12">
	<div class="table-responsive">
		<table id="dash-table" class="table table-bordered table-hover" style="font-size:12px;" cellspacing="0">

			<thead>
				<tr>
					<th>UserID</th>
					<th>Nombre</th>
					<th>Usuario</th>
					<th>Rol</th>
					<th>Regional</th>
					<th width="8%">Acción</th>
				</tr>
			</thead>

			<tbody>
				<?php
				// CONSULTA A BD LLAMADAS - TABLA USUARIOS
				$mydbLlamadas->setQuery("
                    SELECT 
                        UserID,
                        Nombre,
                        Username,
                        Rol,
                        Regional
                    FROM usuarios
                    ORDER BY Nombre ASC
                ");

				$cur = $mydbLlamadas->loadResultList();

				foreach ($cur as $result) {

					echo '<tr>';
					echo '<td>' . $result->UserID . '</td>';
					echo '<td>' . $result->Nombre . '</td>';
					echo '<td>' . $result->Username . '</td>';
					echo '<td>' . $result->Rol . '</td>';
					echo '<td>' . $result->Regional . '</td>';

					/*
					 BLOQUEO DE ELIMINACIÓN
					 - Usuario logueado
					 - Rol Administrador
					*/
					if (
						$result->UserID == $_SESSION['ADMIN_USERID']
						|| $result->Rol === 'Administrador'
					) {
						$disabled = 'disabled';
					} else {
						$disabled = '';
					}

					echo '<td align="center">

                            <a title="Editar"
                               href="index.php?view=edit&id=' . $result->UserID . '"
                               class="btn btn-primary btn-sm">
                               <span class="fa fa-edit fw-fa"></span>
                            </a>

                            <a title="Eliminar"
                               href="controller.php?action=delete&id=' . $result->UserID . '"
                               class="btn btn-danger btn-sm ' . $disabled . '"
                               onclick="return confirm(\'¿Está seguro de eliminar este usuario?\')">
                               <span class="fa fa-trash fw-fa"></span>
                            </a>

                          </td>';

					echo '</tr>';
				}
				?>
			</tbody>

		</table>
	</div>
</div>

<!-- DATATABLE -->
<script>
	$(document).ready(function () {
		$('#dash-table').DataTable({
			"pageLength": 10,
			"order": [[1, "asc"]]
		});
	});
</script>