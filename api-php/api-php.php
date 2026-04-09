<?php
// Cabeçalho

    header("Content-Type: application/json");

    $metodo = $_SERVER['REQUEST_METHOD'];

    // echo 'Método de Requisição: ' . $metodo;

    switch ($metodo) {
        case 'GET':
            echo 'Requisição GET';
            break;
        case 'POST':
            echo 'Requisição POST';
            break;
        default:
            echo 'Método de requisição não suportado';
            break;
    };


    // $usuarios =
    //     [
    //         [
    //             "id" => 1,
    //             "nome" => "Maria Souza",
    //             "email" => "maria@email.com"
    //         ],
    //         [
    //             "id" => 2,
    //             "nome" => "João Silva",
    //             "email" => "joao@email.com"
    //         ]
    //     ];

    // echo json_encode($usuarios);

?>