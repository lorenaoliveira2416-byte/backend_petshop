<?php
//arquivo obrigatorio de configuração
$host="localhost";
$dbname="petshop";//unica variavel a ser mudado
$user="root";
$pass="";

try{
$con = new PDO("mysql:host=$host;dbname=$dbname;
charset=utf8", $user, $pass);
$con->setAttribute(PDO::ATTR_ERRMODE,
PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    http_response_code(500);
    echo_json_encode(["erro" => "Falha na conexão: " .
    $e->getMessage()]);
    exit;
}
?>