<?php
//logica de negocio
require "config.php"; //importar codigo

$rota = $_GET["rota"] ?? "teste";

// a maioria das functions possuem essa estrutura de acesso ao Bd
// o que muda de uma para outra é o conteúdo da QUERY

function listarAnimais($con){ //rota=animais
    $stmt = $con->query("SELECT * FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarRacas($con){ //rota=racas
    $stmt = $con->query("SELECT raca FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarEspecies($con){ //rota=especies
    $stmt = $con->query("SELECT especie FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularIdadeMedia($con){ //rota=mediaidade
    $stmt = $con->query("SELECT AVG(idade) AS idade_media FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarServicos($con){ //rota=servicos
    $stmt = $con->query("SELECT * FROM servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarCategoria($con){ //rota=categoria
    $stmt = $con->query("SELECT categoria FROM servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularPreco($con){ //rota=preco
    $stmt = $con->query("SELECT AVG(preco) AS preco_medio FROM servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularDuracao($con){ //rota=duracao
    $stmt = $con->query("SELECT AVG(duracao_minutos) AS duracao FROM servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

//listarServicos
//listarCategoria
//calcularPreco
//cacularDuracao
//criar uma query que una as duas tabelas

function teste(){
    echo json_encode(["erro" => "Escolha uma rota válida!"]);
}

switch($rota){

case('animais'):
    listarAnimais($con);
    break;

case('racas'):
    listarRacas($con);
    break;

case('especies'):
    listarEspecies($con);
    break;

case('mediaidade'):
    calcularIdadeMedia($con);
    break;

case('servicos'):
    listarServicos($con);
    break;

case('categoria'):
    listarCategoria($con);
    break;

case('preco'):
    calcularPreco($con);
    break;

case('duracao'):
    calcularDuracao($con);
    break;

default:
   teste(); 
}