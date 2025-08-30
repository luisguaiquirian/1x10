<?
	include './partials/header.php';
  
	$system->sql = "SELECT SUM(ELECTORES) as electores from priorizados";
	$tot_elect = $system->sql();

	$system->sql = "SELECT Count(cedula) AS votos FROM votantes";
	$totalvotos = $system->sql(); 

	$system->sql = "SELECT Count(*) AS votos_ins FROM nomina WHERE check_voto = 1";
	$totalvotos_insti = $system->sql(); 

	
	$tvi = $totalvotos_insti[0]->votos_ins;	                    
	$calc = ($totalvotos[0]->votos * 100) / $tot_elect[0]->electores;                  
	$porc_part =  number_format(round($calc,2),2,",",".");
?>
<div class="col-md-2">
	
	<div id=contadores>
  
	  <div class="col-md-12 well" style="padding-bottom: 5px;margin-bottom: 5px;">
		<div class="col-md-7"><h5 style="vertical-align: middle;" >Porcentaje de Participación</h5></div>
		<div class="col-md-5"><span style="font-family: impact;font-size: 23px"><?php echo $porc_part. "%" ?></span></div>
	  </div>
  
	</div>
  </div>
	<div class="col-md-10">
		<h2 class="text-center"><span class="subrayado_rojo">Resumen estadal de Postulaciones</span></h2>
		
		<p id="aviso" class="alert alert-success text-center letras_chicas" style="display: none;">Registro Eliminado con Éxito&nbsp;<i class="fa fa-exclamation-circle"></i></p>

		<p id="aviso_error" class="alert alert-danger text-center letras_chicas" style="display: none;">No se puede eliminar este registro porque tiene registros asociados&nbsp;<i class="fa fa-exclamation-circle"></i></p>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 3, "desc" ]]' data-page-length='100'  width="100%" id="tabla" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left">Municipio</th>
					<th class="text-left">Cedula</th>
					<th class="text-center">Nombre Postulado</th>
					<th class="text-center">Votos</th>
					<th class="text-center">Tipo</th>
                    </tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT
                    Sum(postulados_g.cant_votos) AS votos,
                    municipios.municipio,
                    postulados_g.cedula,
                    postulados_g.nombre,
                    postulados_g.cant_votos,
                    postulados_g.tipo
                    FROM
                    postulados_g
                    INNER JOIN municipios ON municipios.id_estado = postulados_g.estado AND municipios.id_municipio = postulados_g.municipio
                    WHERE
                    postulados_g.cant_votos <> 0
                    GROUP BY
                    postulados_g.cedula,
                    postulados_g.tipo";
					foreach ($system->sql() as $row) 
					{	
 
						echo '<tr>
								<td class="text-left">'.$row->municipio.'</td>
								<td class="text-left">'.$row->cedula.'</td>
								<td>'.$row->nombre.'</td>
								<td>'.$row->votos.'</td>
								<td>'.$row->tipo.'</td>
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
					data: {action: 'eliminar_num', id: id},
				})
				.done(function(data){
					if(data.r)
					{
						tr.remove()
						$('#aviso').show('slow/400/fast',function(){
							setTimeout(function(){
								$("#aviso").hide('slow/400/fast')
							},1500)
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