<?
	include './partials/header.php';
	//include './recibir_votos_p.php';

?>

	<div class="col-md-12">
		<h2 class="text-center"><span class="subrayado_rojo">Mensajes Erroneos</span></h2>
		
		<p id="aviso" class="alert alert-success text-center letras_chicas" style="display: none;">Registro descartado con Éxito&nbsp;<i class="fa fa-exclamation-circle"></i></p>

		<p id="aviso_error" class="alert alert-danger text-center letras_chicas" style="display: none;">No se puede eliminar este registro porque tiene registros asociados&nbsp;<i class="fa fa-exclamation-circle"></i></p>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 3, "desc" ]]' data-page-length='50'  width="100%" id="tabla" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left">Nº</th>
					<th class="text-left">Teléfono</th>
					<th class="text-left">Mensaje</th>
					<th class="text-left">Hora</th>
                    <th class="text-center">Acciones</th>				
                    </tr>
			</thead>
			<tbody class="text-center">
				<?
        $system->sql = "SELECT * FROM mensajes WHERE estatus = 0";
$n = 1;
                    foreach ($system->sql() as $row) 
					{	
                        $update_h = date("H:i:s",strtotime($row->update));
$botones = '<button class="btn btn-danger btn-sm eliminar" data-eliminar="'.$row->id.'"><i class="fa fa-trash"></i></button>';					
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
								<td class="text-left">'.$row->telefono.'</td>
								<td class="text-left">'.$row->mensaje.'</td>
								<td>'.$update_h.'</td>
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
					agree = confirm('¿Esta seguro que desea descartar este registro?')

			if(agree)
			{
				$.ajax({
					url: 'operacion_presidentes.php',
					type: 'POST',
					dataType: 'JSON',
					data: {action: 'descartar_num', estatus: 1,id: id},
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