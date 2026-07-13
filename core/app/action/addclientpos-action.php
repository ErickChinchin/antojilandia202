<?php
header('Content-Type: application/json');

if(count($_POST) > 0){
    $name = trim($_POST["name"]);
    $lastname = trim($_POST["lastname"]);
    if($name == "" || $lastname == ""){
        echo json_encode(array("status" => "error", "message" => "Nombre y apellido son obligatorios."));
        exit;
    }
    $client = new PersonData();
    $client->name = $name;
    $client->lastname = $lastname;
    $client->dni = isset($_POST["dni"]) ? trim($_POST["dni"]) : "";
    $client->phone1 = isset($_POST["phone1"]) ? trim($_POST["phone1"]) : "";
    $client->email1 = isset($_POST["email1"]) ? trim($_POST["email1"]) : "";
    $client->address1 = isset($_POST["address1"]) ? trim($_POST["address1"]) : "";
    $client->add_client();
    $id = Database::getCon()->insert_id;
    echo json_encode(array(
        "status" => "success",
        "id" => $id,
        "name" => $name . " " . $lastname,
        "dni" => $client->dni
    ));
}
