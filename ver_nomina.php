<?
	include './partials/header.php';
	$system->table = "nomina";
	$nomina = $system->find_plus($_GET['id']);

?>
	<br><br>
	<div class="col-md-offset-2 col-md-8">
		<div class="panel panel-default">
			<div class="panel-heading">Datos del Funcionario<h3><?= $nomina->nombre_completo; ?><a href="registrar_nomina.php?modificar=<?= $nomina->id; ?>" class="btn btn-success btn-sm pull-right">Editar&nbsp;<i class="fa fa-edit"></i></a></h3></div>
			<div class="panel-body">
				<table class="table table-striped">
					<tbody>
						<tr>
							<td><strong>Carnet de la Patria Nro. : </strong><?= $nomina->carnetpatria; ?></td>
							<td colspan="2"><strong>Centro V. : </strong><?= $nomina->nombre_centro; ?></td>
						</tr>
						<tr>
							<td><strong>Fecha Nac. : </strong><?= date('d-m-Y',strtotime($nomina->fecha_nacimiento)); ?></td>
							<td><strong>Cargo : </strong><?= $nomina->cargo; ?></td>
						</tr>
						<tr>
							<td><strong>Sector Barrio : </strong><?= $nomina->sector; ?></td>
							<td><strong>Urbanismo : </strong><?= $nomina->urbanismo2; ?></td>
						</tr>
						<tr>
							<td><strong>Calle : </strong><?= $nomina->calle; ?></td>
							<td><strong>Casa : </strong><?= $nomina->casa; ?></td>
						</tr>
					</tbody>
				</table>
				<a href="escritorio_presidentes.php" class="pull-right">Volver al listado de Nominas</a>
			</div>
		</div>
	</div>

<?
	include './partials/footer.php';
?>