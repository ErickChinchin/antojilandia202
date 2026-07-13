<?php
$total = 0;
$cart = isset($_SESSION["cart"]) ? $_SESSION["cart"] : array();
?>
<div class="card">
  <div class="card-header">
    <div class="row">
      <div class="col-8">RESUMEN DE VENTA</div>
      <div class="col-4 text-end">
        <a href="index.php?view=clearcartpos" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
      </div>
    </div>
  </div>
  <div class="card-body p-0">
    <?php if(count($cart)>0): ?>
      <table class="table table-sm table-hover mb-0">
        <thead>
          <tr class="bg-light">
            <th>Cant.</th>
            <th>Producto</th>
            <th class="text-end">Total</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($cart as $p):
            $product = ProductData::getById($p["product_id"]);
          ?>
          <tr>
            <td><?php echo $p["q"]; ?></td>
            <td class="small"><?php echo $product->name; ?></td>
            <td class="text-end fw-bold">$ <?php 
              $pt = $product->price_out * $p["q"]; 
              $total += $pt; 
              echo number_format($pt, 2); 
            ?></td>
            <td class="text-end">
              <button class="btn btn-link btn-sm text-danger p-0" onclick="deleteFromCart(<?php echo $product->id; ?>)">
                <i class="bi bi-x-circle"></i>
              </button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      
      <div class="p-3 bg-light border-top">
        <div class="d-flex justify-content-between mb-1">
          <span>Subtotal:</span>
          <span>$ <?php echo number_format($total * 0.84, 2); ?></span>
        </div>
        <div class="d-flex justify-content-between mb-1">
          <span>IVA (16%):</span>
          <span>$ <?php echo number_format($total * 0.16, 2); ?></span>
        </div>
        <div class="d-flex justify-content-between h5 mt-2 pt-2 border-top">
          <span class="fw-bold">TOTAL:</span>
          <span class="fw-bold text-primary">$ <?php echo number_format($total, 2); ?></span>
        </div>
      </div>

      <div class="p-3">
        <form method="post" id="processsellpos" action="index.php?view=processsellpos">
          <div class="mb-3">
            <label class="form-label small">Cliente</label>
            <?php $clients = PersonData::getClients(); ?>
            <select name="client_id" class="form-select form-select-sm" id="client_select_pos">
              <option value="">-- NINGUNO --</option>
              <?php foreach($clients as $client):?>
                <option value="<?php echo $client->id;?>"><?php echo $client->name." ".$client->lastname; if($client->dni){ echo " (C.I.: ".$client->dni.")"; }?></option>
              <?php endforeach;?>
            </select>
            <div class="d-grid gap-2 mt-2">
              <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#searchClientModalPos">
                  <i class="bi bi-search"></i> Buscar por Cédula
              </button>
              <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#newClientModalPos">
                  <i class="bi bi-person-plus"></i> Nuevo Cliente
              </button>
            </div>
          </div>
          <!-- Modal de búsqueda de clientes -->
          <div class="modal fade" id="searchClientModalPos" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Buscar Cliente por Cédula</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
<div class="modal-body">
                   <div class="mb-3">
                       <label class="form-label">Cédula de Identidad</label>
                       <div class="input-group">
                           <input type="text" id="dni_search_pos" class="form-control" placeholder="Ingrese cédula de identidad...">
                           <button type="button" class="btn btn-primary" onclick="searchClientByDniPos()">
                               <i class="bi bi-search"></i> Buscar
                           </button>
                       </div>
                   </div>
                   <div id="client_search_results_pos"></div>
               </div>
              </div>
            </div>
          </div>
          <!-- Modal de nuevo cliente -->
          <div class="modal fade" id="newClientModalPos" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Nuevo Cliente</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="mb-2">
                    <label class="form-label small">Nombre*</label>
                    <input type="text" id="nc_name" class="form-control form-control-sm" placeholder="Nombre">
                  </div>
                  <div class="mb-2">
                    <label class="form-label small">Apellido*</label>
                    <input type="text" id="nc_lastname" class="form-control form-control-sm" placeholder="Apellido">
                  </div>
                  <div class="mb-2">
                    <label class="form-label small">Cédula de Identidad</label>
                    <input type="text" id="nc_dni" class="form-control form-control-sm" placeholder="C.I.">
                  </div>
                  <div class="mb-2">
                    <label class="form-label small">Teléfono</label>
                    <input type="text" id="nc_phone" class="form-control form-control-sm" placeholder="Teléfono">
                  </div>
                  <div class="mb-2">
                    <label class="form-label small">Email</label>
                    <input type="text" id="nc_email" class="form-control form-control-sm" placeholder="Email">
                  </div>
                  <div class="mb-2">
                    <label class="form-label small">Dirección</label>
                    <input type="text" id="nc_address" class="form-control form-control-sm" placeholder="Dirección">
                  </div>
                  <div id="nc_result" class="small"></div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                  <button type="button" class="btn btn-primary btn-sm" onclick="createClientPos()">
                    <i class="bi bi-check-lg"></i> Guardar Cliente
                  </button>
                </div>
              </div>
            </div>
          </div>
          <script>
          $(document).ready(function(){
              $("#dni_search_pos").on("keyup", function(e){
                  if(e.keyCode === 13){
                      searchClientByDniPos();
                  }
              });
              $(document).on("click", ".select-client-pos", function(){
                  var clientId = $(this).data("id");
                  $("#client_select_pos").val(clientId);
                  $("#searchClientModalPos").modal("hide");
              });
          });
          function searchClientByDniPos(){
              var dni = $("#dni_search_pos").val();
              if(dni.length < 1){ return; }
              $.get("./?action=searchclient", {dni: dni}, function(data){
                  $("#client_search_results_pos").html(data);
              });
          }
          </script>
          <div class="mb-3">
            <label class="form-label small">Descuento</label>
            <input type="number" name="discount" class="form-control form-control-sm" value="0" id="discount_pos">
          </div>
          <div class="mb-3">
            <label class="form-label small text-success fw-bold">Efectivo Recibido</label>
            <input type="number" name="money" required class="form-control" id="money_pos" step="0.01">
          </div>
          <input type="hidden" name="total" value="<?php echo $total; ?>">
          <input type="hidden" name="is_cotization" id="is_cotization_pos" value="0">
          <button type="button" class="btn btn-outline-secondary w-100 mb-2" id="btn_cotizar_pos">
            <i class="bi bi-file-earmark-text me-1"></i> COTIZAR (sin afectar inventario)
          </button>
          <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-check-circle me-1"></i> FINALIZAR VENTA
          </button>
        </form>
      </div>
    <?php else: ?>
      <div class="p-5 text-center text-muted">
        <i class="bi bi-cart-x" style="font-size: 3rem;"></i>
        <p class="mt-2">El carrito está vacío.</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
  function createClientPos(){
    var name = $("#nc_name").val().trim();
    var lastname = $("#nc_lastname").val().trim();
    if(name == "" || lastname == ""){
      $("#nc_result").html('<div class="alert alert-warning py-1 small">Nombre y apellido son obligatorios.</div>');
      return;
    }
    $.post("./?action=addclientpos", {
      name: name,
      lastname: lastname,
      dni: $("#nc_dni").val(),
      phone1: $("#nc_phone").val(),
      email1: $("#nc_email").val(),
      address1: $("#nc_address").val()
    }, function(resp){
      if(resp.status === "success"){
        var opt = $("<option>").val(resp.id).text(resp.name + (resp.dni ? " (C.I.: " + resp.dni + ")" : ""));
        $("#client_select_pos").append(opt);
        $("#client_select_pos").val(resp.id);
        $("#nc_result").html('<div class="alert alert-success py-1 small">Cliente creado: ' + resp.name + '</div>');
        setTimeout(function(){ $("#newClientModalPos").modal("hide"); }, 800);
      } else {
        $("#nc_result").html('<div class="alert alert-danger py-1 small">' + (resp.message || 'Error al crear cliente') + '</div>');
      }
    }, "json").fail(function(){
      $("#nc_result").html('<div class="alert alert-danger py-1 small">Error de conexión.</div>');
    });
  }

	$("#processsellpos").submit(function(e){
		e.preventDefault();
    var discount = parseFloat($("#discount_pos").val()) || 0;
    var total = <?php echo $total; ?>;
    var isCot = $("#is_cotization_pos").val() === "1";

    if(isCot){
      Swal.fire({
        title: 'Generar Cotización',
        text: 'Se generará una cotización sin afectar el inventario.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#5856d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Generar Cotización',
        cancelButtonText: 'Cancelar'
      }).then((result) => {
        if (result.isConfirmed) {
          this.submit();
        }
      });
      return;
    }

		var money = $("#money_pos").val();
		if(parseFloat(money) < (total - discount)){
			Swal.fire('Error', 'El efectivo recibido es insuficiente.', 'error');
		}else{
      var cambio = parseFloat(money) - (total - discount);
      Swal.fire({
        title: 'Confirmar Venta',
        text: 'Cambio para el cliente: $' + cambio.toFixed(2),
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, finalizar',
        cancelButtonText: 'Cancelar'
      }).then((result) => {
        if (result.isConfirmed) {
          this.submit();
        }
      });
		}
	});

  $("#btn_cotizar_pos").on("click", function(){
    $("#is_cotization_pos").val("1");
    $("#processsellpos").submit();
  });
</script>
