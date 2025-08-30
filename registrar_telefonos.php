<?
	include './partials/header.php';
	$telf = null;
	$centros = null;
	
	if(isset($_GET['modificar']))
	{
		
		$system->table = 'telefonos';
		
		$telf = $system->find_numero($_GET['modificar']);
		
		$system->sql = "SELECT CODIGO, NOMBRE from tabla_mesa_2018";

		$centros = $system->sql();		
        
        $system->sql = "SELECT * from municipios where id_estado = 17";

		$municipios = $system->sql();
	}
?>
	<!-- Link aqui para no embasurar el header -->

	<link rel="stylesheet" href="./assets/css/select2.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/personal.css">

	<!-- ==================================================== -->
<!--<style>
        input, select {text-transform: uppercase;}
    </style>-->	
    <h2 class="text-center"><span class="subrayado_rojo">Registro de Número de Teléfonos Permitidos</span></h2>
    <br /><br />
	<div class="container">
		<form action="operacion_presidentes.php" autocomplete="off" class="form-horizontal" id="form_registro" method="POST">
			
			<input type="hidden" name="action" value="<?= $telf ? 'modificar_num' : 'grabar_num'; ?>">
			<input type="hidden" id="id_modificar" name="id_modificar" value="<?= $telf ? $telf->id : ''; ?>">

			<div class="form-group">
				<label for="nombre" class="control-label col-md-2 letras_medianas">Nombre</label>
				<div class="col-md-4">
					<input type="text" class="form-control" required="" id="nombre" name="nombre"
						value="<?= $telf ? $telf->nombre : ''; ?>" autofocus="autofocus" onkeyup="javascript:this.value=this.value.toUpperCase();">
				</div>
				<label for="numero" class="control-label col-md-2 letras_medianas">Número de Teléfono</label>
				<div class="col-md-4">
					<input type="text" class="form-control" id="numero" name="numero" pattern="[0-9]{11}" required=""
					value="<?= $telf ? $telf->numero : ''; ?>">
				</div> 
			</div>
  <fieldset>		
  				<label for="ctro_votacion" class="control-label col-md-2 letras_medianas">Centro Votación</label>
				<div class="col-md-10">
					<select name="ctro_votacion" id="ctro_votacion" tabindex="0" required="" class="form-control" disabled="disabled">
                    	<option value=""></option>
						<?
							if($centros)
							{
								foreach ($centros as $rs) 
								{
									if($telf->ctro_votacion == $rs->CODIGO)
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
             <br /><br />
            <fieldset>		
  				<label for="municipio" class="control-label col-md-2 letras_medianas">Municipio</label>
				<div class="col-md-10">
					<select name="municipio" id="municipio" class="form-control">
                    	<option value=""></option>
						<?
							if($municipios)
							{
								foreach ($municipios as $rs) 
								{
									if($telf->municipio == $rs->id_municipio)
									{
										echo '<option value="'.$rs->id_municipio.'" selected>'.$rs->municipio.'</option>';	
									}
									else
									{
										echo '<option value="'.$rs->id_municipio.'">'.$rs->municipio.'</option>';	
									}
								}
							}
						?>
					</select>
				</div> 
                </fieldset>
             </div>
             <br /><br />
             <div class="form-group">
				<div class="col-md-4 col-md-offset-3">
			<button type="submit" id="button_enviar" class="btn btn-primary btn-block">Enviar&nbsp;<i class="fa fa-send"></i></button>
				</div>
				<div class="col-md-3 col-md-offset-2">
					<a href="directorio.php" class="letras_chicas">Volver al Directorio Telefónico</a>
				</div>
			</div>			
          </div>
          </form>
        </div>
      </div>
    </div><br />
            <div class="oculto" id="div_escondido">
				<p class="alert alert-success text-center letras_chicas"> 
						<? if($telf)
						{
							echo '¡Registro Modificado con Éxito!';
						}
						else
						{
							echo '¡Registro Exitoso!... Desea Registrar otro Número de Teléfono?
										<button type="button" class="btn btn-default btn-sm" id="agg_si">Si</button>
										<button type="button" class="btn btn-default btn-sm" id="agg_no">No</button>';
						}
						?> 
				</p>
			</div>
			<div class="oculto" id="div_escondido1">
				<p class="alert alert-danger text-center letras_chicas"> Número de Teléfono Repetido &nbsp;<i class="fa fa-exclamation-circle"></i></p>
			</div>

<?
	include './partials/footer.php';
?>
<script src="./assets/js/select2.js"></script>
<script>
	$(function(){
		
		$("#ctro_votacion").select2();
		$("#municipio").select2();
		$("#nombre").change(function(event) {
			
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
        
        $("#nombre").change(function(event) {
			
				datos = {
					action : 'buscar_muni',

				}

			$.getJSON('operacion_presidentes.php',datos, function(data){
				var filas = '<option></option>'

				$.grep(data, function(i,e){
					filas += '<option value="'+i.id_municipio+'">'+i.municipio+'</option>'
				})

				$("#municipio").html(filas)
			})
		})
		
		$("#form_registro").submit(function(e){
			
			e.preventDefault()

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
							$("#agg_si").focus()
							if(typeof(data.modificar) != 'undefined')
							{
								setTimeout(function(){
									window.location.replace('directorio.php');
								},1000)
							}
						})
					}
					else
					{
						$("#div_escondido1").show('slow/400/fast/',function(){
							setTimeout(function(){
								$("#div_escondido1").hide('fast')
							},1500)
						})
					}
				}
			})
		})
		
		$("#agg_si").click(function(e){
			$("#div_escondido").hide('fast')
			$("#button_enviar").prop('disabled',false)
			$("#nombre").prop('readonly',false)
			$("#numero").prop('readonly',false)
			$("#nombre").focus()
		})
		$("#agg_no").click(function(e){
			window.location.replace('directorio.php')
		})
		$("#numero").click(function(e){
			$("#numero").prop('disabled',false)
			$("#ctro_votacion").prop('disabled',false)
		})
		$("#nombre").blur(function(e){
			var modi = $("#id_modificar").val()
			var numero = $("#numero").val()
			if (modi.length > 0){ $("#numero").val(numero)
			}else{$("#numero").val('')}
			$("#ctro_votacion").prop('disabled',false)
			
		})
	})
</script>