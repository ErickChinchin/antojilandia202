<?php
$curr_user = UserData::getById($_SESSION["user_id"]);
if($curr_user->kind != 0){
    $_SESSION["error"] = "No tiene permisos para eliminar compras.";
    Core::redir("./index.php?view=res");
    exit;
}

$sell = SellData::getById($_GET["id"]);
$operations = OperationData::getAllProductsBySellId($_GET["id"]);

foreach ($operations as $op) {
	$op->del();
}

$sell->del();
$_SESSION["success"] = "Compra eliminada correctamente (inventario revertido).";
Core::redir("./index.php?view=res");

?>
