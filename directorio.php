<?
	include './partials/header.php';
	//include './recibir_votos_p.php';

?>

	<div class="col-md-12">
		<h2 class="text-center"><span class="subrayado_rojo">Directorio Telefónico - Lista Blanca</span></h2>
		
		<p id="aviso" class="alert alert-success text-center letras_chicas" style="display: none;">Registro Eliminado con Éxito&nbsp;<i class="fa fa-exclamation-circle"></i></p>

		<p id="aviso_error" class="alert alert-danger text-center letras_chicas" style="display: none;">No se puede eliminar este registro porque tiene registros asociados&nbsp;<i class="fa fa-exclamation-circle"></i></p>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 0, "asc" ]]' data-page-length='10'  width="100%" id="tabla" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left">Nº</th>
					<th class="text-left">Municipio</th>
					<th class="text-left">Nombre Centro</th>
					<th class="text-left">Electores</th>
					<th class="text-center">Nombre Completo</th>
					<th class="text-center">Número Telefónico</th>
                    <th class="text-center">Acciones</th>				
                    </tr>
			</thead>
			<tbody class="text-center">
				<?
        $system->sql = "SELECT
telefonos.id,
telefonos.numero,
telefonos.nombre,
telefonos.ctro_votacion,
telefonos.municipio,
telefonos.estado,
centro_votaciones.nombre_centro,
municipios.municipio,
centro_votaciones.electores as electores,
centro_votaciones.meta
FROM
telefonos
INNER JOIN centro_votaciones ON telefonos.ctro_votacion = centro_votaciones.ctro_prop
INNER JOIN municipios ON municipios.id_municipio = centro_votaciones.municipio and municipios.id_estado = 17
ORDER BY
telefonos.municipio ASC,
centro_votaciones.electores DESC";
$n = 1;
                    foreach ($system->sql() as $row) 
					{	
$botones = '<a href="registrar_telefonos.php?modificar='.$row->id.'" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></a>&nbsp;<button class="btn btn-danger btn-sm eliminar" data-eliminar="'.$row->id.'"><i class="fa fa-trash"></i></button>';					
					$system->sql = "SELECT
Count(*) AS trans,
telefonos.nombre
FROM
votantes
INNER JOIN telefonos ON votantes.telefono = telefonos.numero
GROUP BY telefono";
					$total = $system->sql(); 
 
						echo '<tr>
								<td class="text-left">'.$n.'</td>
								<td class="text-left">'.$row->municipio.'</td>
								<td class="text-left">'.$row->nombre_centro.'</td>
								<td class="text-left">'.$row->electores.'</td>
								<td>'.$row->nombre.'</td>
								<td>'.$row->numero.'</td>
								<td>'.$botones.'</td></tr>';	
$n++;                        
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