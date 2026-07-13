<?php
$curr_user = UserData::getById($_SESSION["user_id"]);
if($curr_user->kind != 0 && $curr_user->kind != 1){
    $_SESSION["error"] = "No tiene permisos para acceder a esta sección.";
    print "<script>window.location='index.php?view=home';</script>";
    exit;
}
$branch_id = ($curr_user->kind == 1) ? $curr_user->branch_id : null;
$cotizations = SellData::getCotizations($branch_id);
$total_cot = 0;
$total_discount = 0;
foreach($cotizations as $c){ $total_cot += $c->total; $total_discount += $c->discount; }
?>
<div class="row">
	<div class="col-md-12">
		<h1><i class="bi bi-file-earmark-text"></i> Cotizaciones</h1>
		<p class="text-muted">Listado de cotizaciones generadas (no afectan el inventario ni la caja).</p>

		<div class="row mb-4">
			<div class="col-md-4">
				<div class="card shadow-sm border-0">
					<div class="card-body p-3 d-flex align-items-center">
						<div class="bg-primary text-white p-3 me-3 rounded-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
							<i class="bi bi-file-earmark-text fs-4"></i>
						</div>
						<div>
							<div class="fs-5 fw-bold text-primary"><?php echo count($cotizations); ?></div>
							<div class="text-medium-emphasis text-uppercase fw-semibold small" style="font-size: 0.75rem;">Cotizaciones</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="card shadow-sm border-0">
					<div class="card-body p-3 d-flex align-items-center">
						<div class="bg-info text-white p-3 me-3 rounded-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
							<i class="bi bi-currency-dollar fs-4"></i>
						</div>
						<div>
							<div class="fs-5 fw-bold text-info">$<?php echo number_format($total_cot, 2); ?></div>
							<div class="text-medium-emphasis text-uppercase fw-semibold small" style="font-size: 0.75rem;">Subtotal Bruto</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="card shadow-sm border-0">
					<div class="card-body p-3 d-flex align-items-center">
						<div class="bg-success text-white p-3 me-3 rounded-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
							<i class="bi bi-cash-stack fs-4"></i>
						</div>
						<div>
							<div class="fs-5 fw-bold text-success">$<?php echo number_format($total_cot - $total_discount, 2); ?></div>
							<div class="text-medium-emphasis text-uppercase fw-semibold small" style="font-size: 0.75rem;">Total Neto</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card">
			<div class="card-header">COTIZACIONES</div>
			<div class="card-body p-0">
				<?php if(count($cotizations) > 0): ?>
					<div class="table-responsive">
						<table class="table table-bordered table-hover table-sm mb-0">
							<thead>
								<th>Folio/ID</th>
								<th>Cliente</th>
								<th>Sucursal</th>
								<th>Atendido Por</th>
								<th>Total Neto</th>
								<th>Fecha</th>
								<th>Acciones</th>
							</thead>
							<tbody>
								<?php foreach($cotizations as $sell):
									$client_name = "Público General";
									if($sell->person_id != "") {
										$client = $sell->getPerson();
										if($client != null) { $client_name = $client->name . " " . $client->lastname; }
									}
									$user_name = "Sistema";
									if($sell->user_id != "") {
										$user = $sell->getUser();
										if($user != null) { $user_name = $user->name . " " . $user->lastname; }
									}
									$branch_name = "—";
									if($sell->branch_id != "") {
										$branch = $sell->getBranch();
										if($branch != null) { $branch_name = $branch->name; }
									}
								?>
								<tr>
									<td>#<?php echo $sell->id; ?></td>
									<td><?php echo $client_name; ?></td>
									<td><?php echo $branch_name; ?></td>
									<td><?php echo $user_name; ?></td>
									<td><strong>$ <?php echo number_format($sell->total - $sell->discount, 2); ?></strong></td>
									<td><?php echo $sell->created_at; ?></td>
									<td style="width: 120px;">
										<a href="index.php?view=onesell&id=<?php echo $sell->id; ?>" class="btn btn-xs btn-info text-white" title="Ver Detalle">
											<i class="bi bi-eye"></i> Detalle
										</a>
									</td>
								</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php else: ?>
					<div class="p-4 text-center">
						<h2>No hay cotizaciones</h2>
						<p>Aún no se ha generado ninguna cotización.</p>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<br><br><br><br><br>
	</div>
</div>
