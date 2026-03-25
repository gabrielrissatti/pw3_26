<?php
// Garante que nada foi enviado antes
if (ob_get_length()) ob_clean();

// Headers corretos
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // evita bloqueio CORS
http_response_code(200);

// Dados
$usuarios = [
    [
        "id" => 1,
        "nome" => "João",
        "email" => "joao@email.com",
        "dependentes"=>[
            ["nome"=>"Dedylon", "idade"=>39],
            ["nome"=>"Edson", "idade"=>50]
        ]
    ],
    [
        "id" => 2,
        "nome" => "Maria",
        "email" => "maria@email.com"
    ],
    [
        "id" => 3,
        "nome" => "Carlos",
        "email" => "carlos@email.com"
    ]
];

// Resposta padronizada
$response = [
    "status" => "ok",
    "total" => count($usuarios),
    "dados" => $usuarios
];

// Retorno JSON limpo
echo json_encode(
    $response,
    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
);

exit;

?>