<?
	include './partials/header.php';
	//include './recibir_votos_p.php';
?>
<div class="row">
	<div class="col-md-6">
		<h2 class="text-center"><span class="subrayado_rojo">GOBERNADORES</span></h2>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 1, "desc" ]]' data-page-length='10'  width="100%" id="tabla" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left">Cédula</th>
					<th class="text-left">Nombre del Postulado</th>
					<th class="text-center">Cantidad de Votos</th>
					<th class="text-center">Fecha</th>
					<th class="text-center">Hora</th>
                    </tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT * from rechazados_p WHERE tipo = 'G'";
					foreach ($system->sql() as $row) 
					{	
                        $update_f = date("d-m-Y",strtotime($row->update));
                        $update_h = date("H:i:s",strtotime($row->update));
						echo '<tr>
								<td class="text-left">'.$row->cedula.'</td>
								<td class="text-left">'.$row->nombre.'</td>
								<td>'.$row->cant_votos.'</td>
								<td>'.$update_f.'</td>
								<td>'.$update_h.'</td>
								</tr>';					
					}
				?>
			</tbody>
		</table>
	</div>

	<div class="col-md-6">
		<h2 class="text-center"><span class="subrayado_rojo">ALCALDES</span></h2>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 1, "desc" ]]' data-page-length='10'  width="100%" id="tabla1" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left">Cédula</th>
					<th class="text-left">Nombre del Postulado</th>
					<th class="text-center">Cantidad de Votos</th>
					<th class="text-center">Fecha</th>
					<th class="text-center">Hora</th>
                    </tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT * from rechazados_p WHERE tipo = 'A'";
					foreach ($system->sql() as $row) 
					{	
                        $update_f = date("d-m-Y",strtotime($row->update));
                        $update_h = date("H:i:s",strtotime($row->update));
						echo '<tr>
								<td class="text-left">'.$row->cedula.'</td>
								<td class="text-left">'.$row->nombre.'</td>
								<td>'.$row->cant_votos.'</td>
								<td>'.$update_f.'</td>
								<td>'.$update_h.'</td>								</tr>';					
					}
				?>
			</tbody>
		</table>
	</div>
    </div>
    <div class="row">
	<div class="col-md-6">
		<h2 class="text-center"><span class="subrayado_rojo">CONCEJALES</span></h2>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 1, "desc" ]]' data-page-length='10'  width="100%" id="tabla2" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left">Cédula</th>
					<th class="text-left">Nombre del Postulado</th>
					<th class="text-center">Cantidad de Votos</th>
					<th class="text-center">Fecha</th>
					<th class="text-center">Hora</th>                    </tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT * from rechazados_p WHERE tipo = 'C'";
					foreach ($system->sql() as $row) 
					{	
                        $update_f = date("d-m-Y",strtotime($row->update));
                        $update_h = date("H:i:s",strtotime($row->update));
						echo '<tr>
								<td class="text-left">'.$row->cedula.'</td>
								<td class="text-left">'.$row->nombre.'</td>
								<td>'.$row->cant_votos.'</td>
								<td>'.$update_f.'</td>
								<td>'.$update_h.'</td>								</tr>';					
					}
				?>
			</tbody>
		</table>
	</div>

	<div class="col-md-6">
		<h2 class="text-center"><span class="subrayado_rojo">DIPUTADOS</span></h2>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 1, "desc" ]]' data-page-length='10'  width="100%" id="tabla3" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left">Cédula</th>
					<th class="text-left">Nombre del Postulado</th>
					<th class="text-center">Cantidad de Votos</th>
					<th class="text-center">Fecha</th>
					<th class="text-center">Hora</th>                    </tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT * from rechazados_p WHERE tipo = 'D'";
					foreach ($system->sql() as $row) 
					{	
                        $update_f = date("d-m-Y",strtotime($row->update));
                        $update_h = date("H:i:s",strtotime($row->update));
						echo '<tr>
								<td class="text-left">'.$row->cedula.'</td>
								<td class="text-left">'.$row->nombre.'</td>
								<td>'.$row->cant_votos.'</td>
								<td>'.$update_f.'</td>
								<td>'.$update_h.'</td>								</tr>';					
					}
				?>
			</tbody>
		</table>
	</div>
    </div>
<?
	include './partials/footer.php';
?>
<script>
	$(function(){
		
		$("#tabla,#tabla1,#tabla2,#tabla3").dataTable({
 
 			language: {url : './assets/json/esp.json'}
			
		})
	})
</script>