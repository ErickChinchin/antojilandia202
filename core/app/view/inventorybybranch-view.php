<?php
$curr_user = UserData::getById($_SESSION["user_id"]);
if($curr_user->kind != 0 && $curr_user->kind != 1){
    $_SESSION["error"] = "No tiene permisos para acceder a esta sección.";
    print "<script>window.location='index.php?view=home';</script>";
    exit;
}
$branches = BranchData::getAll();
$products = ProductData::getAll();

$branchTotals = array();
foreach($branches as $b){
    $branchTotals[$b->id] = array("units" => 0, "value" => 0.0, "lines" => 0);
}
$grandUnits = 0;
$grandValue = 0.0;
foreach($branches as $b){
    foreach($products as $p){
        $q = OperationData::getQYesF($p->id, $b->id);
        if($q > 0){
            $branchTotals[$b->id]["units"] += $q;
            $branchTotals[$b->id]["value"] += $q * $p->price_out;
            $branchTotals[$b->id]["lines"]++;
            $grandUnits += $q;
            $grandValue += $q * $p->price_out;
        }
    }
}
?>
<div class="row">
	<div class="col-md-12">
		<h1><i class="bi bi-bar-chart"></i> Inventario por Sucursal</h1>
		<p class="text-muted">Totales de productos (unidades y valor) disponibles en cada sucursal.</p>

		<div class="row mb-4">
			<div class="col-md-6">
				<div class="card shadow-sm border-0">
					<div class="card-body p-3 d-flex align-items-center">
						<div class="bg-primary text-white p-3 me-3 rounded-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
							<i class="bi bi-box-seam fs-4"></i>
						</div>
						<div>
							<div class="fs-5 fw-bold text-primary"><?php echo $grandUnits; ?></div>
							<div class="text-medium-emphasis text-uppercase fw-semibold small" style="font-size: 0.75rem;">Total Unidades (todas las sucursales)</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-6">
				<div class="card shadow-sm border-0">
					<div class="card-body p-3 d-flex align-items-center">
						<div class="bg-success text-white p-3 me-3 rounded-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
							<i class="bi bi-currency-dollar fs-4"></i>
						</div>
						<div>
							<div class="fs-5 fw-bold text-success">$<?php echo number_format($grandValue, 2); ?></div>
							<div class="text-medium-emphasis text-uppercase fw-semibold small" style="font-size: 0.75rem;">Valor Total de Inventario</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card">
			<div class="card-header">TOTALES POR SUCURSAL</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-bordered table-hover table-sm mb-0">
						<thead>
							<th>Sucursal</th>
							<th>Productos con stock</th>
							<th>Total Unidades</th>
							<th>Valor de Inventario</th>
						</thead>
						<tbody>
							<?php foreach($branches as $b): ?>
							<tr>
								<td><strong><?php echo $b->name; ?></strong></td>
								<td><?php echo $branchTotals[$b->id]["lines"]; ?></td>
								<td><?php echo $branchTotals[$b->id]["units"]; ?></td>
								<td><strong>$ <?php echo number_format($branchTotals[$b->id]["value"], 2); ?></strong></td>
							</tr>
							<?php endforeach; ?>
							<tr class="table-secondary fw-bold">
								<td>TOTAL GENERAL</td>
								<td></td>
								<td><?php echo $grandUnits; ?></td>
								<td>$ <?php echo number_format($grandValue, 2); ?></td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
		<br><br><br><br><br>
	</div>
</div>
