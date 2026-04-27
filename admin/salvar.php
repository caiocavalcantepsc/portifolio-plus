<?php
session_start();

// Verificar se está logado
if(!isset($_SESSION['logado'])) {
    http_response_code(401);
    die('Acesso negado');
}

// Receber os dados
$dados = file_get_contents('php://input');

// Validar JSON
if(json_decode($dados) === null) {
    http_response_code(400);
    die('JSON inválido');
}

// Salvar no arquivo (volta uma pasta)
$caminho = '../dados/conteudo.json';
if(file_put_contents($caminho, $dados)) {
    echo json_encode(['sucesso' => true]);
} else {
    http_response_code(500);
    echo json_encode(['sucesso' => false]);
}
?>