<?
	include './partials/header.php';
	
	$system->table = 'users';
	$system->where = 'nivel = 2';
	$presidentes = $system->count();

	$system->table = 'nomina';
	$nomina = $system->count();

	$system->table = '1x10';
	$trabajdores = $system->count();

	$system->sql = "SELECT COUNT(nomina.id) as nomina
									 from nomina 
									WHERE nomina.tipo_voto = 1";

	$votos_favor_nomina = $system->sql(); 
	
	 $system->sql = "SELECT COUNT(*) as trabajadores
									from 1x10 
									WHERE tipo_voto = 1";

	$votos_1x10_nomina_favor = $system->sql();

	$system->sql = "SELECT COUNT(nomina.id) as nomina
								 from nomina 
								WHERE nomina.tipo_voto = 0";

	$votos_contra_nomina = $system->sql(); 

 	$system->sql = "SELECT COUNT(*) as trabajadores
								from 1x10 
								WHERE tipo_voto = 0";

	$votos_1x10_nomina_contra = $system->sql();

	
?>

	<div class="col-lg-2">
    
	<br><br>
		<div class="col-md-12">
			<div class="panel panel-warning">
				<div class="panel-heading">
					<h5>Estadísticas del Sistema</h5>
				</div>
				<div class="panel-body">
					<ul class="list-group">
						<a href="#" class="list-group-item"><strong>Nro. inst.:</strong> <span class="badge" style="background-color: orange;"><?= $presidentes; ?></span></a>
					  <a href="#" class="list-group-item"><strong>Nomina:</strong> <span class="badge" style="background-color: orange;"><?= $nomina; ?></span></a>
					  <a href="#" class="list-group-item"><strong>1x10:</strong> <span class="badge" style="background-color: orange;"><?= $trabajdores; ?></span></a>
					  <a href="#" class="list-group-item"><strong>Votos <i class="fa fa-plus"></i></strong> : <span class="badge" style="background-color: orange;"><?= $votos_favor_nomina[0]->nomina + $votos_1x10_nomina_favor[0]->trabajadores; ?></span></a>
					  <a href="#" class="list-group-item"><strong>Votos -</strong> : <span class="badge" style="background-color: orange;"><?= $votos_contra_nomina[0]->nomina + $votos_1x10_nomina_contra[0]->trabajadores; ?></span></a>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-10">
		<h2 class="text-center"><span class="subrayado_rojo">Registro de Administradores de Instituciones</span></h2>
		
		<p id="aviso" class="alert alert-success text-center letras_chicas" style="display: none;">Registro Eliminado con Éxito&nbsp;<i class="fa fa-exclamation-circle"></i></p>

		<p id="aviso_error" class="alert alert-danger text-center letras_chicas" style="display: none;">No se puede eliminar este registro porque tiene registros asociados&nbsp;<i class="fa fa-exclamation-circle"></i></p>
		<br>
		<table class="table table-striped table-condensed" id="tabla">
			<thead>
				<tr>
					<th class="text-center">Municipio</th>
					<th class="text-center">Parroquía</th>
					<th class="text-center">Nombre Completo</th>
					<th class="text-center">Empresa</th>
                    <th class="text-center">Total Nómina</th>
					<th class="text-center">Teléfono</th>
					<th class="text-center"></th>
				</tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT *,
									(SELECT municipio from municipios where id_estado = 17 and id_municipio = users.id_municipio) as municipio,
									(SELECT parroquia from parroquias where id_estado = 17 and id_municipio = users.id_municipio and id_parroquia = users.id_parroquia) as parroquia
									from users where nivel = 2";
					foreach ($system->sql() as $row) 
					{	
						$system->sql = "SELECT count(*) as total from nomina where id_user = ".$row->id."";

						$total = $system->sql(); 
						$botones = '<a href="ver_presidente.php?id='.$row->id.'" class="btn btn-primary btn-sm"><i class="fa fa-search"></i></a>
							<button class="btn btn-danger btn-sm eliminar" data-eliminar="'.$row->id.'"><i class="fa fa-trash"></i></button>';
						echo '<tr>
								<td>'.$row->municipio.'</td>
								<td>'.$row->parroquia.'</td>
								<td>'.$row->nombre_completo.'</td>
								<td><span class="badge letras_chicas" style="background-color: #337ab7;">'.$row->nombre_empresa.'</span></td>';
								$t = "";
								if ($total[0]->total > 0)
								{
									
								echo '<td><span class="badge letras_chicas" style="background-color: DARKGREEN;">'.$total[0]->total.'</span></td>';
								}
								if ($total[0]->total == 0)
								{
								echo '<td><span class="badge letras_chicas" style="background-color: DARKRED;">'.$total[0]->total.'</span></td>';
								}
							echo	'<td>'.$row->telefono.'</td>
								<td>'.$botones.'</td>
							</tr>';
					}
				?>
			</tbody>
		</table>
	</div>
<?
	include './partials/footer.php';
?>
<script>
	$(function(){
		
		$("#tabla").dataTable({
			language: {url : './assets/json/esp.json'}
		})

		$(".eliminar").click(function(){
			var id = $(this).data().eliminar,
					tr = $(this).parent().parent(),
					agree = confirm('¿Esta seguro que desea eliminar este registro?')

			if(agree)
			{
				$.ajax({
					url: 'operacion_presidentes.php',
					type: 'POST',
					dataType: 'JSON',
					data: {action: 'eliminar', id: id},
				})
				.done(function(data){
					if(data.r)
					{
						tr.remove()
						$('#aviso').show('slow/400/fast',function(){
							setTimeout(function(){
								$("#aviso").hide('slow/400/fast')
							},1500)
							window.location.reload()
						})	
					}
					else
					{
						$('#aviso_error').show('slow/400/fast',function(){
							setTimeout(function(){
								$("#aviso_error").hide('slow/400/fast')
							},1500)
						})		
					}					
				})
			}	
		})
	})
</script>