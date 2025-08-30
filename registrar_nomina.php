<?
	include './partials/header.php';
	$usuario = null;
	$parroquias = null;
	$centros = null;
	$sectores = null;
	$urbanismos = null;
	if(isset($_GET['modificar']))
	{
		$system->table = 'nomina';
		
		$usuario = $system->find_plus($_GET['modificar']);


		$system->sql = "SELECT id_parroquia, parroquia from parroquias where id_municipio = $usuario->id_municipio and id_estado = 17";
		
		$parroquias = $system->sql();

		$system->sql = "SELECT CODIGO, NOMBRE from tabla_mesa_2018";

		$centros = $system->sql();
		
		$system->sql = "SELECT * FROM sectores WHERE id_municipio2 = $usuario->id_municipio and id_parroquia2 = $usuario->id_parroquia";
		
		$sectores = $system->sql();
		
		$system->sql = "SELECT * FROM urbanismos WHERE id_municipio3 = $usuario->id_municipio and id_parroquia3 = $usuario->id_parroquia and $usuario->sector_barrio = sector_barrio2";
		
		$urbanismos = $system->sql();


	}
?>
	<!-- Link aqui para no embasurar el header -->

	<link rel="stylesheet" href="./assets/css/select2.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/personal.css">
	<link rel="stylesheet" href="./assets/css/bootstrap-datepicker.css">
	<!-- ==================================================== -->
<!--<style>
        input, select {text-transform: uppercase;}
    </style>-->	
	<h2 class="text-center">Registro de Nómina<h2>
	<br>
	<div class="container">
			<div class="oculto" id="div_escondido1">
				<p id="repetido" class="alert alert-danger text-center letras_chicas"> &nbsp;<i class="fa fa-exclamation-circle"></i></p>
			</div>
		<form action="operacion_nomina.php" class="form-horizontal" id="form_registro" method="POST">
			
			<input type="hidden" name="action" value="<?= $usuario ? 'modificar' : 'grabar'; ?>">
			<input type="hidden" name="id_user" value="<?= $_SESSION['user_id']; ?>">
			<input type="hidden" name="id_modificar" value="<?= $usuario ? $usuario->id : ''; ?>">

			<div class="form-group">
				<label for="" class="control-label col-md-2 letras_medianas">Cédula</label>
				<div class="col-md-4">
					<input type="number" class="form-control" required="" id="cedula" name="cedula"
						value="<?= $usuario ? $usuario->cedula : ''; ?>" autofocus="autofocus">
				</div>
				<label for="" class="control-label col-md-2 letras_medianas">Nombre Completo</label>
				<div class="col-md-4">
					<input type="text" class="form-control" id="nombre_completo" name="nombre_completo" required="required"
					value="<?= $usuario ? $usuario->nombre_completo : ''; ?> " readonly onkeyup="javascript:this.value=this.value.toUpperCase();">
				</div> 
			</div>
			<div class="form-group">
				<label for="" class="control-label col-md-2 letras_medianas">Municipio</label>
				<div class="col-md-4">
					<select required name="id_municipio" id="id_municipio" required="" class="form-control" disabled="disabled">
						<option value=""></option>
						<?
							$system->sql = "SELECT id_municipio, municipio from municipios where id_estado = 17";
							foreach ($system->sql() as $rs) 
							{

								if($usuario->id_municipio == $rs->id_municipio)
								{

									echo '<option value="'.$rs->id_municipio.'" selected>'.$rs->municipio.'</option>';	
								}
								else
								{
									echo '<option value="'.$rs->id_municipio.'">'.$rs->municipio.'</option>';	
								}

							}
						?>
					</select>
				</div> 
				<label for="" class="control-label col-md-2 letras_medianas">Parroquia</label>
				<div class="col-md-4">
					<select required name="id_parroquia" id="id_parroquia" required="" class="form-control" disabled="disabled">
						<option value=""></option>
						<?
							if($parroquias)
							{
								foreach ($parroquias as $rs) 
								{
									if($usuario->id_parroquia == $rs->id_parroquia)
									{
										echo '<option value="'.$rs->id_parroquia.'" selected>'.$rs->parroquia.'</option>';	
									}
									else
									{
										echo '<option value="'.$rs->id_parroquia.'">'.$rs->parroquia.'</option>';		
									}
								}
							}
						?>
					</select>
				</div> 
			</div>
			<div class="form-group">
				<label for="" class="control-label col-md-2 letras_medianas">Sector</label>
				<div class="col-md-3">
					<select required id="sector_barrio" name="sector_barrio" class="form-control" disabled="disabled">
                    <option></option>
                    <?
							if($sectores)
							{
								foreach ($sectores as $rs) 
								{
									if($usuario->sector_barrio == $rs->id_sector)
									{
										echo '<option value="'.$rs->id_sector.'" selected>'.$rs->sector.'</option>';	
									}
									else
									{
										echo '<option value="'.$rs->id_sector.'">'.$rs->sector.'</option>';		
									}
								}
							}
						?>
                    </select>
				</div>
                <div class="col-md-1">
                <button name="agre_sect" id="agre_sect" type="button" class="btn btn-success btn-block" title="Agregar Sector" data-toggle="modal" data-target="#modal_sector" ><i class="fa fa-plus"></i></button> 
              </div>
				<label for="" class="control-label col-md-2 letras_medianas">Urbanismo</label>
				<div class="col-md-3">
					<select required style="text-transform:uppercase" id="urbanismo" name="urbanismo" class="form-control" disabled="disabled">
                    <option></option>
                    <?
							if($urbanismos)
							{
								foreach ($urbanismos as $rs) 
								{
									if($usuario->urbanismo == $rs->id_urbanismo)
									{
										echo '<option value="'.$rs->id_urbanismo.'" selected>'.$rs->urbanismo2.'</option>';	
									}
									else
									{
										echo '<option value="'.$rs->id_urbanismo.'">'.$rs->urbanismo2.'</option>';		
									}
								}
							}
						?>
                    </select>
				</div>
                <div class="col-md-1">
                <button id="agre_urb" type="button" class="btn btn-success btn-block" title="Agregar Urbanismo" data-toggle="modal" data-target="#modal_urbanismo"><i class="fa fa-plus"></i></button> 
              </div>
			</div>
			<div class="form-group">
				<label for="" class="control-label col-md-2 letras_medianas">Calle</label>
				<div class="col-md-4">
					<input type="text" class="form-control" id="calle" name="calle"
						value="<?= $usuario ? $usuario->calle : ''; ?>" <?= $usuario ? '' : 'readonly'; ?> onkeyup="javascript:this.value=this.value.toUpperCase();">
				</div>
				<label for="" class="control-label col-md-2 letras_medianas">Casa</label>
				<div class="col-md-4">
					<input type="text" class="form-control" id="casa" name="casa"
						value="<?= $usuario ? $usuario->casa : ''; ?>" <?= $usuario ? '' : 'readonly'; ?> onkeyup="javascript:this.value=this.value.toUpperCase();">
				</div>
			</div>
			<div class="form-group">
				<label for="" class="control-label col-md-2 letras_medianas">Cargo</label>
				<div class="col-md-4">
					<input type="text" class="form-control" id="cargo" name="cargo" required=""
							value="<?= $usuario ? $usuario->cargo : ''; ?>" readonly="readonly" onkeyup="javascript:this.value=this.value.toUpperCase();">
				</div>
				<label for="" class="control-label col-md-2 letras_medianas">Télefono</label>
				<div class="col-md-4">
					<input type="text" class="form-control" id="telefono" name="telefono" pattern="[0-9]{11}" required=""
						value="<?= $usuario ? $usuario->telefono : ''; ?>" readonly>
				</div> 
			</div>
             <div class="form-group">
<!--                   <label for="" class="col-md-2 control-label letras_medianas">Carnet de la Patria (Código): </label>
                  <div class="col-md-1">
                    <label for="carnet1" class="radio-inline control-label letras_medianas">
                      <input type="radio" id="carnet1" name="tienecarnet" value="1" required 
                      <?/* if($usuario){ if($usuario->tienecarnet == 1){ echo 'checked'; }} */ ?>>                      
                      Si
                    </label>
                  </div>
                  <div class="col-md-4">
                    <label for="carnet2" class="radio-inline control-label letras_medianas">
                      <input type="radio" id="carnet2" name="tienecarnet" value="0" required
                      <? /* if($usuario){ if($usuario->tienecarnet == 0){ echo 'checked'; }} */ ?>>
                      No
                    </label>
                  </div>
                <fieldset id="field_hide" style="display: none">
                    <label for="" class="col-md-2 control-label letras_medianas">Código Carnet: </label>
                    <div class="col-md-10">
                      <input type="text" id="carnetpatria" name="carnetpatria" pattern="[0-9]{10}" class="form-control" value="<?= $usuario ? $usuario->carnetpatria : ''; ?>">
                  </div>
                  </fieldset>
                  </div> -->
			<div class="form-group">
  <!-- <label class="col-md-2 control-label letras_medianas" for="foraneo">¿Vota Fuera del estado?</label>
  <div class="col-md-1"> 
    <label class="radio-inline letras_medianas" for="radios-1">
      <input type="radio" name="foraneo" id="radios-1" value="1" required="required"  <? /* if($usuario){ if($usuario->foraneo == 1){ echo 'checked'; }} */ ?>>
      Si
    </label> 
    </div>
    <div class="col-md-4">
    <label class="radio-inline letras_medianas" for="radios-0">
      <input type="radio" name="foraneo" id="radios-0" value="0" required="required"  <? /* if($usuario){ if($usuario->foraneo == 0){ echo 'checked'; }} */ ?>>
      No
    </label>
  </div> -->		
  <fieldset id="centro_oculto">		
  				<label for="ctro_votacion" class="control-label col-md-2 letras_medianas">Centro Votación</label>
				<div class="col-md-10">
					<select name="ctro_votacion" id="ctro_votacion" required="" class="form-control" disabled="disabled" size="50">
						<option value=""></option>
						<?
							if($centros)
							{
								foreach ($centros as $rs) 
								{
									if($usuario->ctro_votacion == $rs->CODIGO)
									{
										echo '<option value="'.$rs->CODIGO.'" selected>'.$rs->NOMBRE.'</option>';	
									}
									else
									{
										echo '<option value="'.$rs->CODIGO.'">'.$rs->NOMBRE.'</option>';	
									}
								}
							}
						?>
					</select>
				</div> 
                </fieldset>
             </div>
			<div class="form-group">
				<label for="" class="control-label col-md-2 letras_medianas">Fecha Nacimiento</label>
					<div class="col-md-4">
						<input type="text" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento"
							value="<?= $usuario ? date('d-m-Y',strtotime($usuario->fecha_nacimiento)) : ''; ?>" readonly>
                            
					</div>
				<label for="" class="col-md-2 letras_medianas">Voto Favor</label>
				<div class="col-md-1">
					<label for="tipo_voto1" class="radio-inline letras_medianas"><input type="radio" id="tipo_voto1" name="tipo_voto" required="" value="1"
						<? if($usuario){ if($usuario->tipo_voto == 1){ echo 'checked'; }} ?>>Si</label>
				</div>
				<div class="col-md-1">
						<label for="tipo_voto2" class="radio-inline letras_medianas"><input type="radio" id="tipo_voto2" name="tipo_voto" required="" value="0"
							<? if($usuario){ if($usuario->tipo_voto == 0){ echo 'checked'; }} ?>>No</label>
				</div>
			</div>
			<div class="form-group">
				<div class="col-md-4 col-md-offset-3">
					<button type="submit" id="button_enviar" class="btn btn-primary btn-block">Enviar&nbsp;<i class="fa fa-send"></i></button>
				</div>
				<div class="col-md-3 col-md-offset-2">
					<a href="escritorio_presidentes.php" class="letras_chicas">Volver al listado de la nomina</a>
				</div>
			</div>
			<div class="oculto" id="div_escondido">
				<p class="alert alert-success text-center letras_chicas"> 
						<? if($nomina)
						{
							echo '¡Registro Modificado con Éxito!';
						}
						else
						{
							echo '¡Registro Exitoso!... Desea Registrar otra cuenta?
										<button type="button" class="btn btn-default btn-sm" id="agg_si">Si</button>
										<button type="button" class="btn btn-default btn-sm" id="agg_no">No</button>';
						}
						?> 
				</p>
			</div>
		</form>
	</div>
    <!-- Modal para agregar sector donde vive el votante-->
    <div class="modal fade" id="modal_sector" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            <h3 class="modal-title centrar" id="myModalLabel" style="color: #FFF;">Agregar Sector&nbsp;&nbsp;<i class="fa fa-file-text-o" aria-hidden="true"></i></h3>
          </div>
          <form action="operacion_presidentes.php" class="form-horizontal" method="post" id="form_registro2">
          <div class="modal-body">
            <div class="row">
              <div class="form-group">
			<input type="hidden" name="action" value="<?= $sector ? 'modificar' : 'grabar_sector'; ?>">
			<input type="hidden" name="id_municipio" value="<?= $_SESSION['user_id']; ?>">
			<input type="hidden" name="id_parroquia" value="<?= $nomina ? $nomina->id : ''; ?>">

			<div class="form-group">
				<input type="hidden" name="id_municipio2" id="id_municipio2">
				<input type="hidden" name="id_parroquia2" id="id_parroquia2" >
			</div>

                <label class="control-label col-md-3 letras_medianas">Nombre del Sector:</label>
                <div class="col-md-6">
                  <input type="text" name="sector" id="sector" class="form-control" onkeyup="javascript:this.value=this.value.toUpperCase();">
                </div>
                <div class="col-md-3">
                  <button type="submit" class="btn btn-danger btn-sm btn-block" id="boton_grabar_sector">Grabar&nbsp;<i class="fa fa-save"></i></button>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar&nbsp;&nbsp;<i class='fa fa-remove' aria-hidden='true'></i></button>
          </div>
			<div class="oculto" id="div_escondido_s">
				<p class="alert alert-success text-center letras_chicas"> 
						<? if($nomina)
						{
							echo '¡Registro Modificado con Éxito!';
						}
						else
						{
							echo '¡Registro Exitoso!... ';
						}
						?> 
				</p>
			</div>
			<div class="oculto" id="div_escondido1s">
				<p class="alert alert-danger text-center letras_chicas"> Sector Repetido&nbsp;<i class="fa fa-exclamation-circle"></i></p>
			</div>
          </form>
        </div>
      </div>
    </div>
    <!--Fin ventana modal sector donde vive el votante-->
    
    <!--Ventana Modal para agregar el urbanismo-->
    <div class="modal fade" id="modal_urbanismo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            <h3 class="modal-title centrar" id="myModalLabel" style="color: #FFF;">Agregar Urbanismo&nbsp;&nbsp;<i class="fa fa-file-text-o" aria-hidden="true"></i></h3>
          </div>
          <form action="operacion_presidentes.php" class="form-horizontal" method="post" id="form_registro3">
          <div class="modal-body">
            <div class="row">
              <div class="form-group">
			<input type="hidden" name="action" value="<?= $sector ? 'modificar' : 'grabar_urbanismo'; ?>">
			<input type="hidden" name="id_municipio" value="<?= $_SESSION['user_id']; ?>">
			<input type="hidden" name="id_parroquia" value="<?= $nomina ? $nomina->id : ''; ?>">

			<div class="form-group">
				<input type="hidden" name="id_municipio3" id="id_municipio3">
				<input type="hidden" name="id_parroquia3" id="id_parroquia3">
                <input type="hidden" name="sector_barrio2" id="sector_barrio2">
			</div>

                <label class="control-label col-md-3 letras_medianas">Nombre del Urbanismo:</label>
                <div class="col-md-6">
                  <input type="text" name="urbanismo2" id="urbanismo2" class="form-control" onkeyup="javascript:this.value=this.value.toUpperCase();">
                </div>
                <div class="col-md-3">
                  <button type="submit" class="btn btn-danger btn-sm btn-block" id="boton_grabar_urbanismo">Grabar&nbsp;<i class="fa fa-save"></i></button>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar&nbsp;&nbsp;<i class='fa fa-remove' aria-hidden='true'></i></button>
			<div class="oculto" id="div_escondido_u">
				<p class="alert alert-success text-center letras_chicas"> 
						<? if($nomina)
						{
							echo '¡Registro Modificado con Éxito!';
						}
						else
						{
							echo '¡Registro Exitoso!... ';
						}
						?> 
				</p>
			</div>
			<div class="oculto" id="div_escondido1u">
				<p class="alert alert-danger text-center letras_chicas"> Urbanismo Repetido &nbsp;<i class="fa fa-exclamation-circle"></i></p>
			</div>
          </div>
          </form>
        </div>
      </div>
    </div>
    <!--    Fin de Ventana modal Urbanismo-->
<?
	include './partials/footer.php';
?>
<script src="./assets/js/select2.js"></script>
<script src="./assets/js/bootstrap-datepicker.js"></script>
<script src="./assets/js/bootstrap-datepicker.es.min.js"></script>
<script>
	$(function(){

		$("#ctro_votacion").select2();
		$("#sector_barrio").select2();
		$("#urbanismo").select2();

		$("#fecha_nacimiento").datepicker({
			format: 'dd-mm-yyyy',
			autoclose: true,
			language: 'es',
			todayHighlight: true,
			title: "Fecha de Nacimiento",
			startView: 2,
			viewMode: 'years'
		})



		$("#cedula").blur(function(){
			var ced = $(this).val()
			$.getJSON('operacion_nomina.php',{ced: ced, action: 'buscar_nomina'}, function(data)
			{	
				if(Object.keys(data).length > 0)
				
				{
					var nombre = ''

					$("#nombre_completo").val(data[0].nombre_apellido).prop('readonly',false)
					$("#id_municipio").prop('disabled',false)
					$("#id_parroquia").prop('disabled',false)
					$("#telefono").prop('readonly',false)
					$("#sector_barrio").prop('disabled',false)
					$("#urbanismo").prop('disabled',false)
					$("#nombre_empresa").prop('readonly',false)
					$("#email").prop('readonly',false)
					$("#ctro_votacion").prop('disabled',false)
					$("#bloque").prop('readonly',false)
					$("#casa").prop('readonly',false)
					$("#cargo").prop('readonly',false)
					$("#calle").prop('readonly',false)
					$("#carnetpatria").prop('readonly',false)
					$("#field_hide").show('slow/400/fast',function(e){
              		$("#carnetpatria").prop('required',true) })
					$("#centro_oculto").show('slow/400/fast',function(e){
				    $("#ctro_votacion").prop('required',true)})

				}
				else
				{
					$("#nombre_completo").prop('readonly',false)
					$("#id_municipio").prop('disabled',false)
					$("#id_parroquia").prop('disabled',false)
					$("#telefono").prop('readonly',false)
					$("#sector_barrio").prop('disabled',false)
					$("#urbanismo").prop('disabled',false)
					$("#nombre_empresa").prop('readonly',false)
					$("#email").prop('readonly',false)
					$("#ctro_votacion").prop('disabled',false)
					$("#bloque").prop('readonly',false)
					$("#casa").prop('readonly',false)
					$("#cargo").prop('readonly',false)
					$("#carnetpatria").prop('readonly',false)
					$("#calle").prop('readonly',false)
					$("#field_hide").show('slow/400/fast',function(e){
              		$("#carnetpatria").prop('required',false) })
					$("#centro_oculto").show('slow/400/fast',function(e){
					$("#ctro_votacion").prop('required',false)})
				}		
			})
		})


		$("#id_municipio").change(function(event) {
			
			$("#id_parroquia").empty()
			$("#sector_barrio").empty()
			$("#ctro_votacion").empty()
			$("#urbanismo").empty()
			var municipio = $(this).val()

			$.getJSON('operacion_presidentes.php',{action: 'buscar_parroquia', mun: municipio}, function(data){
				var filas = '<option></option>'

				$.grep(data, function(i,e){
					filas += '<option value="'+i.id_parroquia+'">'+i.parroquia+'</option>'
				})

				$("#id_parroquia").html(filas)
			})
		});

		$("#id_parroquia").change(function(event) {
			
			var parroquia = $(this).val(),
				municipio = $("#id_municipio").val(),
				datos = {
					action : 'buscar_ctro_votacion',
					parr: parroquia,
					mun : municipio
				}

			$.getJSON('operacion_presidentes.php',datos, function(data){
				var filas = '<option></option>'

				$.grep(data, function(i,e){
					filas += '<option value="'+i.CODIGO+'">'+i.NOMBRE+'</option>'
				})

				$("#ctro_votacion").html(filas)
			})
		})
		$("#id_parroquia").change(function(event) {
			
			$("#urbanismo").empty()
			var parroquia = $(this).val(),
				municipio = $("#id_municipio").val(),
				datos = {
					action : 'buscar_sector',
					parr: parroquia,
					mun : municipio
				}

			$.getJSON('operacion_presidentes.php',datos, function(data){
				var filas = '<option></option>'

				$.grep(data, function(i,e){
					filas += '<option value="'+i.id_sector+'">'+i.sector+'</option>'
				})

				$("#sector_barrio").html(filas)
			})
		})

		$("#sector_barrio").change(function(event) {
			
			var parroquia = $("#id_parroquia").val(),
				municipio = $("#id_municipio").val(),
				sector = $(this).val()
				datos = {
					action : 'buscar_urbanismo',
					parr: parroquia,
					mun : municipio,
					sect : sector
				}

			$.getJSON('operacion_presidentes.php',datos, function(data){
				var filas = '<option></option>'

				$.grep(data, function(i,e){
					filas += '<option value="'+i.id_urbanismo+'">'+i.urbanismo2+'</option>'
				})

				$("#urbanismo").html(filas)
			})
		})


		$("#form_registro").submit(function(e){
			
			e.preventDefault()

/*			if($("#fecha_nacimiento").val() == "")
			{
				alert("La fecha de nacimiento no puede estar vacia")
				return false
			}
*/
			$.ajax({
				url: $(this).attr('action'),
				type: 'POST',
				data: $(this).serialize(),
				dataType: 'JSON',
				success: function(data)
				{
							


					if(data.r)
					{
						$("#div_escondido").show('slow/400/fast', function(){
							$("#form_registro")[0].reset()
							$("#button_enviar").prop('disabled',true)
							var fila = '<option></option>'

							$("#ctro_votacion").html(fila)	
							$("#ctro_votacion").val('').prop('selected',true).change()
							if(typeof(data.modificar) != 'undefined')
							{
								setTimeout(function(){
									window.location.replace('escritorio_presidentes.php');
								},1000)
							}
						})
					}
					else
					{
					var empresa = data[0].nombre_empresa;
					document.getElementById("repetido").innerHTML ='Usuario Repetido pertenece a: ' + empresa ;
							$("#div_escondido1").show('slow/400/fast/',function(){
							setTimeout(function(data){
								$("#div_escondido1").hide('slow/1400/slow')
							},1500)
						})
					}
				}
				
			})
		})

		$("#form_registro2").submit(function(x){
			
			x.preventDefault()

			$.ajax({
				url: $(this).attr('action'),
				type: 'POST',
				data: $(this).serialize(),
				dataType: 'JSON',
				success: function(data)
				{
					if(data.r)
					{
						$("#div_escondido_s").show('slow/400/fast', function(){
							$("#form_registro2")[0].reset()
							
							setTimeout(function(){
							$("#div_escondido_s").hide('fast')
								},1500)
							setTimeout(function(){	
				            $("#modal_sector").modal('hide');
							},1500)

				            $("#sector_barrio").append('<option value="'+grupo+'">'+grupo+'</option>');
							
							if(typeof(data.modificar) != 'undefined')
							{
								setTimeout(function(){
									window.location.replace('registrar_presidente.php');
								},1000)
							}
						})
					}
					else
					{
						$("#div_escondido1s").show('slow/400/fast/',function(){
							setTimeout(function(){
								$("#div_escondido1s").hide('fast')
							},1500)
						})
					}
				}
			})
		})

		$("#form_registro3").submit(function(y){
			
			y.preventDefault()

			$.ajax({
				url: $(this).attr('action'),
				type: 'POST',
				data: $(this).serialize(),
				dataType: 'JSON',
				success: function(data)
				{
					if(data.r)
					{
						$("#div_escondido_u").show('slow/400/fast', function(){
							$("#form_registro3")[0].reset()
							
							setTimeout(function(){
							$("#div_escondido_u").hide('fast')
								},1500)
							setTimeout(function(){	
				            $("#modal_urbanismo").modal('hide');
							},1500)

				            $("#urbanismo").append('<option value="'+grupo+'">'+grupo+'</option>');

							if(typeof(data.modificar) != 'undefined')
							{
								setTimeout(function(){
									window.location.replace('registrar_presidente.php');
								},1000)
							}
						})
					}
					else
					{
						$("#div_escondido1u").show('slow/400/fast/',function(){
							setTimeout(function(){
								$("#div_escondido1u").hide('fast')
							},1500)
						})
					}
				}
			})
		})

		$("#agg_si").click(function(e){
			$("#div_escondido").hide('fast')
			$("#button_enviar").prop('disabled',false)
			$("#nombre_completo").prop('readonly',true)
			$("#telefono").prop('readonly',true)
			$("#sector_barrio").prop('readonly',true)
			$("#urbanismo").prop('readonly',true)
			$("#bloque").prop('readonly',true)
			$("#casa").prop('readonly',true)
			$("#calle").prop('readonly',true)
			$("#cedula").focus()
		})

  $('[name="tienecarnet"]').click(function(){
        var val = $(this).val()
        if(val == 1)
        {
          $("#field_hide").show('slow/400/fast',function(e){
              $("#carnetpatria").prop('required',true)
          })
        }
        else
        {
          $("#field_hide").hide('slow/400/fast',function(e){
              $("#carnetpatria").prop('required',false)
          }) 
		  $("#carnetpatria").val('')
        }
  })
    $('[name="foraneo"]').click(function(){
        var val = $(this).val()
        if(val == 1)
        {
          $("#centro_oculto").hide('slow/400/fast',function(e){
              $("#ctro_votacion").prop('required',false)
			  $("#ctro_votacion").append('<option value="0" selected="selected">NO VOTA EN ESTE ESTADO</option>');
			            })
        }
        else
        {
          $("#centro_oculto").show('slow/400/fast',function(e){
              $("#ctro_votacion").prop('required',true)
			  $("#ctro_votacion").prop('disabled', false)
			  $("#ctro_votacion option[value='0']").remove();
          }) 
        }
  })
		$("#agg_no").click(function(e){
			window.location.replace('escritorio_presidentes.php')
		})

		$("#agg_si_s").click(function(e){
			$("#div_escondido").hide('fast')
			$("#button_enviar").prop('disabled',false)
			$("#nombre_completo").prop('readonly',true)
			$("#telefono").prop('readonly',true)
			$("#sector_barrio").prop('readonly',true)
			$("#urbanismo").prop('readonly',true)
			$("#bloque").prop('readonly',true)
			$("#casa").prop('readonly',true)
			$("#calle").prop('readonly',true)
			$("#cedula").focus()
		})

		$("#agg_no_s").click(function(e){
            $("#modal_sector").modal('hide');
		})

		$("#agg_si_u").click(function(e){
			$("#div_escondido").hide('fast')
			$("#button_enviar").prop('disabled',false)
			$("#nombre_completo").prop('readonly',true)
			$("#telefono").prop('readonly',true)
			$("#sector_barrio").prop('readonly',true)
			$("#urbanismo").prop('readonly',true)
			$("#bloque").prop('readonly',true)
			$("#casa").prop('readonly',true)
			$("#calle").prop('readonly',true)
			$("#cedula").focus()
		})

		$("#agg_no_u").click(function(e){
            $("#modal_urbanismo").modal('hide');
		})
		
      $("#boton_grabar_sector").click(function(){
        var grupo = $("#sector").val()
		var mun = $("#id_municipio2").val()
		var parr = $("#id_parroquia2").val()
        if(grupo == "")  
        {
          alert("Debe indicar el nombre del nuevo sector");
          $("#sector").focus();
          return false;
        }
        else if(mun == "")
		{
		  alert("Debe seleccionar primero el municipio en el formulario anterior");
          $("#sector").focus();
          return false;

			}
			else if(parr == "")
			{

		  alert("Debe seleccionar primero la parroquia en el formulario anterior");
          $("#sector").focus();
          return false;
			
				}
      });

	$("#sector_barrio").focus(function(e) {
        
        			var parroquia = $("#id_parroquia").val(),
				municipio = $("#id_municipio").val()

			$.getJSON('operacion_presidentes.php',{action: 'buscar_sector', mun: municipio, parr: parroquia}, function(data){
				var filas = '<option></option>'

				$.grep(data, function(i,e){
					filas += '<option value="'+i.id_sector+'">'+i.sector+'</option>'
				})

				$("#sector_barrio").html(filas)
			}) 

    });

	$("#urbanismo").focus(function(e) {
        
        			var parroquia = $("#id_parroquia").val(),
				municipio = $("#id_municipio").val(),
				sector = $("#sector_barrio").val()

			$.getJSON('operacion_presidentes.php',{action: 'buscar_urbanismo', mun: municipio, parr: parroquia, sect: sector}, function(data){
				var filas = '<option></option>'

				$.grep(data, function(i,e){
					filas += '<option value="'+i.id_urbanismo+'">'+i.urbanismo2+'</option>'
				})

				$("#urbanismo").html(filas)
			}) 

    });  
  
      $("#boton_grabar_urbanismo").click(function(){
        var grupo = $("#urbanismo2").val()
		var mun = $("#id_municipio3").val()
		var parr = $("#id_parroquia3").val()
		var urba = $("#urbanismo2").val()
        if(grupo == "")  
        {
          alert("Debe indicar el nombre del nuevo sector");
          $("#urbanismo2").focus();
          return false;
        }
        else if(mun == "")
		{
		  alert("Debe seleccionar primero el municipio en el formulario anterior");
          $("#sector").focus();
          return false;

			}
			else if(parr == "")
			{

		  alert("Debe seleccionar primero la parroquia en el formulario anterior");
          $("#sector").focus();
          return false;
			} 
				
			else if(urba == "")
			{
		  alert("Debe seleccionar primero el urbanismo en el formulario anterior");
          $("#sector").focus();
          return false;
				
				
				}
      });
	  
	  
      $("#agre_sect").click(function(){
		    var municipio = $("#id_municipio").val();
			var parroquia = $("#id_parroquia").val();
			$("#id_municipio2").val(municipio);
			$("#id_parroquia2").val(parroquia);
			});
      $("#agre_urb").click(function(){
		    var municipio = $("#id_municipio").val();
			var parroquia = $("#id_parroquia").val();
			var sector = $("#sector_barrio").val();
			$("#id_municipio3").val(municipio);
			$("#id_parroquia3").val(parroquia);
			$("#sector_barrio2").val(sector);

			});
			
$('#modal_sector').on('shown.bs.modal', function() {
  $('#sector').focus();
})
$('#modal_urbanismo').on('shown.bs.modal', function() {
  $('#urbanismo2').focus();
})

	})
</script>