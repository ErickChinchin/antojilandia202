<?php
if(isset($_POST["branch_id"])){
    $_SESSION["branch_id"] = $_POST["branch_id"];
    unset($_SESSION["cart"]);
}
print "<script>window.location='index.php?view=sellpos';</script>";
