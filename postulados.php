<?
	include './partials/header.php';
	//include './recibir_votos_p.php';
?>
<div class="container-fluid">
<div class="col-md-12">
<h2 class="text-center"><span class="subrayado_rojo">Conteo de Postulaciones</span></h2>
</div>
<div class="row">
	<div class="col-md-6">
		<h3 class="text-center"><span class="subrayado_rojo">GOBERNADORES</span></h3>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 2, "desc" ]]' data-page-length='10'  width="100%" id="tabla" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left">Cédula</th>
					<th class="text-left">Nombre del Postulado</th>
					<th class="text-center">Postulaciones</th>
                    </tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT *, count(*) as post from postulados_g WHERE tipo = 'G' AND cant_votos = 0 GROUP BY cedula";
					foreach ($system->sql() as $row) 
					{	
                        $update_f = date("d-m-Y",strtotime($row->update));
                        $update_h = date("H:i:s",strtotime($row->update));
						echo '<tr>
								<td class="text-left">'.$row->cedula.'</td>
								<td class="text-left">'.$row->nombre.'</td>
								<td>'.$row->post.'</td>
								</tr>';					
					}
				?>
			</tbody>
		</table>
	</div>

	<div class="col-md-6">
		<h3 class="text-center"><span class="subrayado_rojo">ALCALDES</span></h3>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 2, "desc" ]]' data-page-length='10'  width="100%" id="tabla1" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left">Cédula</th>
					<th class="text-left">Nombre del Postulado</th>
					<th class="text-center">Postulaciones</th>
                    </tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT *, count(*) as post from postulados_g WHERE tipo = 'A' AND cant_votos = 0 GROUP BY cedula";
					foreach ($system->sql() as $row) 
					{	
                        $update_f = date("d-m-Y",strtotime($row->update));
                        $update_h = date("H:i:s",strtotime($row->update));
						echo '<tr>
								<td class="text-left">'.$row->cedula.'</td>
								<td class="text-left">'.$row->nombre.'</td>
								<td>'.$row->post.'</td>
                                </tr>';					
					}
				?>
			</tbody>
		</table>
	</div>
    </div>
    <div class="row">
	<div class="col-md-6">
		<h3 class="text-center"><span class="subrayado_rojo">CONCEJALES</span></h3>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 2, "desc" ]]' data-page-length='10'  width="100%" id="tabla2" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left">Cédula</th>
					<th class="text-left">Nombre del Postulado</th>
					<th class="text-center">Postulaciones</th>
                    </tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT *, count(*) as post from postulados_g WHERE tipo = 'C' AND cant_votos = 0 GROUP BY cedula";
					foreach ($system->sql() as $row) 
					{	
                        $update_f = date("d-m-Y",strtotime($row->update));
                        $update_h = date("H:i:s",strtotime($row->update));
						echo '<tr>
								<td class="text-left">'.$row->cedula.'</td>
								<td class="text-left">'.$row->nombre.'</td>
								<td>'.$row->post.'</td>
                                </tr>';					
					}
				?>
			</tbody>
		</table>
	</div>

	<div class="col-md-6">
		<h3 class="text-center"><span class="subrayado_rojo">DIPUTADOS</span></h3>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 2, "desc" ]]' data-page-length='10'  width="100%" id="tabla3" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left">Cédula</th>
					<th class="text-left">Nombre del Postulado</th>
					<th class="text-center">Postulaciones</th>
                    </tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT *, count(*) as post from postulados_g WHERE tipo = 'D' AND cant_votos = 0 GROUP BY cedula";
					foreach ($system->sql() as $row) 
					{	
                        $update_f = date("d-m-Y",strtotime($row->update));
                        $update_h = date("H:i:s",strtotime($row->update));
						echo '<tr>
								<td class="text-left">'.$row->cedula.'</td>
								<td class="text-left">'.$row->nombre.'</td>
								<td>'.$row->post.'</td>								
                                </tr>';					
					}
				?>
			</tbody>
		</table>
	</div>
    </div>
    <div class="row">
	<div class="col-md-6">
		<h3 class="text-center"><span class="subrayado_rojo">CONCEJALES VOTO LISTA</span></h3>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 2, "desc" ]]' data-page-length='10'  width="100%" id="tabla4" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left">Cédula</th>
					<th class="text-left">Nombre del Postulado</th>
					<th class="text-center">Postulaciones</th>                  
                    </tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT *, count(*) as post from postulados_g WHERE tipo = 'CL' AND cant_votos = 0 GROUP BY cedula";
					foreach ($system->sql() as $row) 
					{	
                        $update_f = date("d-m-Y",strtotime($row->update));
                        $update_h = date("H:i:s",strtotime($row->update));
						echo '<tr>
								<td class="text-left">'.$row->cedula.'</td>
								<td class="text-left">'.$row->nombre.'</td>
								<td>'.$row->post.'</td>
                                </tr>';					
					}
				?>
			</tbody>
		</table>
	</div>

	<div class="col-md-6">
		<h3 class="text-center"><span class="subrayado_rojo">DIPUTADOS VOTO LISTA</span></h3>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 2, "desc" ]]' data-page-length='10'  width="100%" id="tabla5" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left">Cédula</th>
					<th class="text-left">Nombre del Postulado</th>
					<th class="text-center">Postulaciones</th>                   
                    </tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT *, count(*) as post from postulados_g WHERE tipo = 'DL' AND cant_votos = 0 GROUP BY cedula";
					foreach ($system->sql() as $row) 
					{	
                        $update_f = date("d-m-Y",strtotime($row->update));
                        $update_h = date("H:i:s",strtotime($row->update));
						echo '<tr>
								<td class="text-left">'.$row->cedula.'</td>
								<td class="text-left">'.$row->nombre.'</td>
								<td>'.$row->post.'</td>						
                                </tr>';					
					}
				?>
			</tbody>
		</table>
	</div>
    </div>
	</div>
<?
	include './partials/footer.php';
?>
<script>
	$(function(){
		
		$("#tabla,#tabla1,#tabla2,#tabla3,#tabla4,#tabla5").dataTable({
 
 			language: {url : './assets/json/esp.json'}
			
		})
	})
</script>