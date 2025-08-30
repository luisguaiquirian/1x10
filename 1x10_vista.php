<?
	include './partials/header.php';
	$system->table = "nomina";
	$nomina = $system->find_plus($_GET['id']);
	$dia = date("Y/m/d");

										
	?>
    <div class="col-md-12">
		<h2 class="text-center"><span class="subrayado_rojo">1 x 10 de:&nbsp;&nbsp;<?= $nomina->nombre_completo; ?></span></h2>
        <br>
        </div>
	<div class="col-md-4">
		<a href="censo_1x10.php?id=<?= $_GET['id']; ?>">Volver al censo 1x10</a>
	</div>
	<div class="col-md-4">
		<a href="1x10_registro.php?id=<?= $_GET['id']; ?>" class="btn btn-success btn-block">Agregar 1x10&nbsp;<i class="fa fa-edit"></i></a>
	</div>
	<br><br><br><br>
	<table class="table table-striped table-condensed" id="tabla">
			<thead>
				<tr>
					<th class="text-center">Nombre Completo</th>
					<th class="text-center">Cédula</th>
					<th class="text-center">Teléfono</th>
					<th class="text-center">Voto Favor</th>
					<? 
					if($dia == '2024/12/15'){
					echo '<th class="text-center">¿Votó?</th>';
					}
					?>
					<th class="text-center"></th>
					<th class="text-center"></th>
				</tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT * from 1x10 where nomina_id = $_GET[id]";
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
                        $voto2 = "";
                        if($row->check_voto == 1)
						{
							$voto2 = '<span class="badge letras_chicas" style="background-color: #078A22; color: #FFF;">Si</span>';
						} 
						else
						{
							$voto2 = '<button class="btn btn-warning btn-sm votar" data-votar="'.$row->id.'">Votar <i class="fa fa-check"></i>';
						}
						$boton= '<button class="btn btn-danger btn-md eliminar" data-eliminar="'.$row->id.'"><i class="fa fa-trash"></i></button>';
						$boton1 = '<a href="1x10_registro.php?id='.$_GET['id'].'&modificar='.$row->id.'" class="btn btn-primary btn-md pull-right">Editar&nbsp;<i class="fa fa-edit"></i></a>';

						echo '<tr>
										<td>'.$row->nombre_completo.'</td>
										<td>'.$row->cedula.'</td>
										<td>'.$row->telefono.'</td>
										<td>'.$voto.'</td>';
															
										if($dia == '2024/12/15'){
											echo '<th class="text-center">'.$voto2.'</th>';
									}
					
										echo'<td>'.$boton1.'</td>
										<td>'.$boton.'</td>
									</tr>';
					}
				?>
			</tbody>
		</table>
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
				$.post('operacion_1x10.php',{action: 'eliminar', id: id}, function(){
					tr.remove()
					$('#aviso').show('slow/400/fast',function(){
						setTimeout(function(){
							$("#aviso").hide()
						},1500)
					})
				})
			}	
		})
	})
</script>
<script>
    $(document).ready(function() {
        $(".votar").click(function(e) {
            //e.preventDefault(); // Evita que el formulario se envíe normalmente
			var id = $(this).data().votar
            // Realiza la solicitud AJAX
            $.ajax({
                url: "operacion_1x10.php", // Ruta al archivo de procesamiento
                type: "POST",
                data: { action: "votar", id: id}, // Datos adicionales si los necesitas
                success: function(response) {
					
					window.location.reload()
                    // Maneja la respuesta del servidor (puede ser un mensaje o datos)
                    console.log("Respuesta del servidor:", response);
					
                },
                error: function(xhr, status, error) {
                    console.error("Error en la solicitud AJAX:", error);
                }
            });
        });
    });
</script>