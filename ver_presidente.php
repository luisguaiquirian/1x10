<?
	include './partials/header.php';
	$system->table = "users";
	$presidente = $system->find_plus($_GET['id']);


	$system->sql = "SELECT count(*) as trabajadores from 1x10 
										INNER JOIN nomina ON nomina.id = 1x10.nomina_id
										where nomina.id_user = $presidente->id;
										";
	$datos = $system->sql();

	$system->sql = "SELECT COUNT(nomina.id) as nomina
									 from nomina 
									WHERE nomina.tipo_voto = 1 and nomina.id_user = $presidente->id";

	$votos_favor_nomina = $system->sql(); 

	 $system->sql = "SELECT COUNT(*) as trabajadores
									from 1x10 
									INNER JOIN nomina ON nomina.id = 1x10.nomina_id
									WHERE 1x10.tipo_voto = 1 and nomina.id_user = $presidente->id";

	$votos_1x10_nomina_favor = $system->sql();

	$system->sql = "SELECT COUNT(nomina.id) as nomina
								 from nomina 
								WHERE nomina.tipo_voto = 0 and nomina.id_user = $presidente->id";

	$votos_contra_nomina = $system->sql(); 

 	$system->sql = "SELECT COUNT(*) as trabajadores
								from 1x10 
								INNER JOIN nomina ON nomina.id = 1x10.nomina_id
								WHERE 1x10.tipo_voto = 0 and nomina.id_user = $presidente->id";

	$votos_1x10_nomina_contra = $system->sql();

?>
  <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="./assets/css/font-awesome.css">
  <link rel="stylesheet" href="./assets/css/style.css">
  <link rel="stylesheet" href="./assets/css/jquery.dataTables.css">
  <link rel="stylesheet" href="./assets/css/dataTables.bootstrap.css">
	<br>
	<div class="col-md-offset-2 col-md-8">
		<div class="panel panel-default">
			<div class="panel-heading">Datos del Usuario<h4><?= $presidente->nombre_completo; ?><a href="#vermas" class="btn btn-primary btn-sm  btn-sm col-md-offset-1" data-toggle="collapse">Mostrar / Ocultar Datos del Usuario</a><a href="registrar_presidentes.php?modificar=<?= $presidente->id; ?>" class="btn btn-success pull-right btn-sm">Editar&nbsp;<i class="fa fa-edit"></i></a></h4></div>
			<div class="panel-body">
            <div class="collapse" id="vermas">
            	<div">
				<table class="table table-striped">
					<tbody>
						<tr>
							<td><strong>Cédula: </strong><?= $presidente->cedula; ?></td>
							<td><strong>Centro V. : </strong><?= $presidente->nombre_centro; ?></td>
							<td colspan="2"><strong>Email: </strong><?= $presidente->email; ?></td>
						</tr>
						<tr>
							<td><strong>Sector Barrio : </strong><?= $presidente->sector; ?></td>
							<td><strong>Urbanismo. : </strong><?= $presidente->urbanismo2; ?></td>
							<td><strong>Calle : </strong><?= $presidente->calle; ?></td>
							<td><strong>Casa N° : </strong><?= $presidente->casa; ?></td>
						</tr>
<!-- 						<tr>
							<td colspan="4"><strong>Carnet de la Patria Nro. : </strong><?/*=  $presidente->carnetpatria; */ ?></td>
						</tr> -->
						<tr>
							<td colspan="4" class="text-center text-primary"><strong><h3>Estadísticas de la Institución</h3></strong></td>
						</tr>
						<tr>
							<td><strong>1 x10:</strong> <span class="badge" style="background-color: orange;"><?= $datos[0]->trabajadores; ?></span></td>
							<td><strong>Votos a Favor</strong> : <span class="badge" style="background-color: orange;"><?= $votos_favor_nomina[0]->nomina + $votos_1x10_nomina_favor[0]->trabajadores; ?></span></td>
							<td colspan="3"><strong>Votos en Contra</strong> : <span class="badge" style="background-color: orange;"><?= $votos_contra_nomina[0]->nomina + $votos_1x10_nomina_contra[0]->trabajadores; ?></span></td>
						</tr>
					</tbody>
				</table>
                                </div>
                </div>
				<a href="escritorio_admin.php" class="pull-right">Volver al listado de la Institución</a>
			</div>
		</div>
	</div>
	<div class="col-md-12">
		<h3 class="text-center">Nomina Registrada</h3>
		
		<table class="table table-striped table-condensed" id="tabla">
			<thead>
				<tr>
					<th class="text-center">Nombre Completo</th>
					<th class="text-center">Cédula</th>
					<th class="text-center">Cargo</th>
					<th class="text-center">Teléfono</th>
					<th class="text-center">Voto Favor</th>
					<th class="text-center">1x10</th>
				</tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT *, (SELECT count(*) from 1x10 where nomina_id = nomina.id) as votantes from nomina where id_user = $presidente->id";
					foreach ($system->sql() as $row) 
					{
						
						$voto = "";
						if($row->tipo_voto == 1)
						{
							$voto = '<span class="badge letras_chicas" style="background-color: #078A22; color: #FFF;">Si</span>';
						} 
						else
						{
							$voto = '<span class="badge letras_chicas" style="background-color: darkred; color: #FFF;">No</span>';
						}

						echo '<tr data-nomina="'.$row->id.'">
								<td>'.$row->nombre_completo.'</td>
								<td>'.$row->cedula.'</td>
								<td>'.$row->cargo.'</td>
								<td>'.$row->telefono.'</td>
								<td>'.$voto.'</td>
								<td class="badge letras_chicas" style=" background-color: #CC0000; color: #FFF;">'.$row->votantes.'</td>
							</tr>';
					}
				?>
			</tbody>
		</table>
	</div>
	<div class="modal fade" id="modal_1x10" tabindex="-1" role="dialog" aria-labelledby="edit" aria-hidden="true" data-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content form-horizontal">
            <div class="modal-header" style="background-color: darkred; color: white">
          		<h3 class="modal-title text-center">1x10 Integrantes</h3>
            </div><!-- /.modal-header -->
            <div class="modal-body">
            	<div class="row">
            		
            	</div>
            	<table class="table table-striped table-condensed" id="tabla_1x10">
								<thead>
									<tr>
										<th class="text-center">Nombre Completo</th>
										<th class="text-center">Cédula</th>
										<th class="text-center">Teléfono</th>
									</tr>
								</thead>
								<tbody class="text-center">
									
								</tbody>
							</table>
            </div><!-- /.modal-body -->
            <div class="modal-footer">
               <button class="btn btn-default" data-dismiss="modal" class="close">cerrar&nbsp;&nbsp;<i class="fa fa-remove"></i></button>
            </div><!-- /.modal-footer -->
        </div><!-- /.modal-content -->    
    </div><!-- /.modal-dialog -->
</div>
<?
	include './partials/footer.php';
?>
<script>
	$(function(){
		$("#tabla").dataTable({
			language: {url : './assets/json/esp.json'}
		})

		$("#tabla").children('tbody').on('click','tr', function(e){
			
			$("#tabla_1x10").children('tbody').empty()

			var nomina = $(e.currentTarget).data().nomina

			$.ajax({
				url: 'operacion_presidentes.php',
				type: 'GET',
				data: {action: 'buscar_1x10', nomina: nomina},
				dataType: "JSON",
				success: function(data)
				{
					var filas = "",
							voto = ""

					if(Object.keys(data).length > 0)
					{
						$.grep(data,function(i,e){

							if(i.tipo_voto == 1)
							{
								voto = '<span class="badge letras_chicas" style="background-color: #078A22; color: #FFF;">Si</span>';
							}
							else
							{
								voto = '<span class="badge letras_chicas" style="background-color: darkred; color: #FFF;">No</span>';
							}

							filas+= '<tr><td>'+i.nombre_completo+'</td><td>'+i.cedula+'</td><td>'+i.telefono+'</td></tr>'
						})

						$("#tabla_1x10 tbody").html(filas)
					}
					else
					{
						filas = '<tr><td colspan="5" class="alert-danger">No hay 1x10 registrado en este personal de nomina</td></tr>'
					}

						$("#tabla_1x10 tbody").html(filas)

					$("#modal_1x10").modal('show')

				}	
			})
		})

	})
</script>