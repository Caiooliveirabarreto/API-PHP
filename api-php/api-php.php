<?php
    header("Content-Type: application/json");

    $metodo = $_SERVER['REQUEST_METHOD'];

    // echo 'Método de Requisição: ' . $metodo;

    $arquivo = 'usuarios.json';

    if (!file_exists($arquivo)) {
        file_put_contents($arquivo, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); 
    }

    $usuarios = json_decode(file_get_contents($arquivo), true); 


    
    // $usuarios =
        // [
        //     {
        //         "id" => 1,
        //         "nome" => "Maria Souza",
        //         "email" => "maria@email.com"
        //     },
        //     {
        //         "id" => 2,
        //         "nome" => "João Silva",
        //         "email" => "joao@email.com"
        //     }
        // ];

    switch ($metodo) {
        case 'GET':
            // echo 'Requisição GET';
            echo json_encode($usuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            break;
        case 'POST':
            // echo 'Requisição POST';
            $dados = json_decode(file_get_contents('php://input'), true);
            if (!isset( $dados['id']) || !isset( $dados['nome']) || !isset( $dados['email'])) {
                http_response_code(400);
                echo json_encode(['Erro' => 'Dados incompletos'], JSON_UNESCAPED_UNICODE);
                exit;
            }
            // print_r($dados);

            $novoUsuario = [
                "id" => $dados['id'],
                "nome" => $dados['nome'],
                "email" => $dados['email']
            ];

            $usuarios[] = $novoUsuario;
            file_put_contents($arquivo, json_encode($usuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            echo json_encode(['Message' => 'Usuário adicionado com sucesso', "usuarios" => $usuarios], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            break;
            // array_push($usuarios, $novoUsuario);
            // echo json_encode('Usuário adicionado com sucesso');
            // print_r($usuarios);
            // break;
        default:
            http_response_code(405);
            echo json_encode(['Erro' => 'Método de requisição não suportado'], JSON_UNESCAPED_UNICODE);
            break;
    };



    // echo json_encode($usuarios);

?>