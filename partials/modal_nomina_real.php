    <!-- Modal Declarar Nómina Real-->
    <div class="modal fade" data-backdrop="static" data-keyboard="false" id="act_tnomina" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
<!--            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
-->            <h3 class="modal-title centrar" id="myModalLabel" style="color: #FFF;">Actualizar Total Nómina&nbsp;&nbsp;<i class="fa fa-file-text-o" aria-hidden="true"></i></h3>
          </div>
          <form action="operacion_presidentes.php" class="form-horizontal" method="post" id="form_registro2">
          <div class="modal-body">
            <div class="row">
            <div class="form-group">
            	<div class="col-md-12">
            <i class="text-warning text-center"><h3>
            Por favor Actualice la cantidad real del total de trabajadores que integran la nómina a su cargo
            </h3></i>
            </div>
            </div>
              <div class="form-group">
			<input type="hidden" name="action" value="actualizar_total_nomina">
			<input type="hidden" name="id" value="<?= $_SESSION['user_id']; ?>">
			<input type="hidden" name="nomina" value='<?= $nomina; ?>'>
      <input type="hidden" name="nominar" value='<?= $declarada[0]->nominareal; ?>'>


                <label class="control-label col-md-3 letras_medianas col-md-offset-1">Total Nómina:</label>
                <div class="col-md-5 ">
                  <input type="text" name="nominareal" id="nominareal" class="form-control" onKeyPress="return soloNumeros(event)">
                </div>
                </div>
                <div class="form-group">
                <div class="col-md-3 col-md-offset-4">
                  <button type="submit" class="btn btn-danger btn-sm btn-block" id="actualizar">Actualizar&nbsp;<i class="fa fa-save"></i></button>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
          </div>
			<div class="oculto" id="div_escondido_s">
				<p class="alert alert-success text-center letras_chicas"> 
						<? if($respuesta = 1)
						{
							echo '¡Registro Modificado con Éxito!';
						}
						else
						{
							echo '¡Actualización Exitosa!... ';
						}
						?> 
				</p>
			</div>
			<div class="oculto" id="div_escondido1s">
				<p class="alert alert-danger text-center letras_chicas"> Valor Declarado es Menor que la nómina actual ingresada &nbsp;<i class="fa fa-exclamation-circle"></i></p>
			</div>
          </form>
        </div>
      </div>
    </div>
    <!--Fin ventana modal -->

