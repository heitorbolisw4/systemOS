<?php
// mostrar erros
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// carregar conexão e model

require __DIR__ . '/db.php';
require __DIR__ . '/models/ordem_servico.php';

// garante que a tabela exista
createTable($pdo);

// Lê a "rota" pela query string: ?action=list, ?action=create, etc.
$action = $_GET['action'] ?? 'list';

// Roteamento simples
switch ($action) {
    case 'list':
        // aqui depois vamos chamar listarOrdens($pdo) e carregar a view de listagem
        $ordens = listarOrdens($pdo);
        require __DIR__ . '/views/ordens/list.php';
        break;

    case 'create':
        // aqui vamos exibir o formulário vazio para criar nova OS
        $os = null;
        require __DIR__ . '/views/ordens/form.php';
        break;

    case 'store':
        // aqui vamos tratar o POST que vem do formulário de criação
        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $dados = [
                'nome_cliente'      => $_POST['nome_cliente'] ?? '',
                'modelo_veiculo'    => $_POST['modelo_veiculo']    ?? '',
                'marca_veiculo'     => $_POST['marca_veiculo']     ?? '',
                'placa'             => $_POST['placa']             ?? '',
                'relato_cliente'    => $_POST['relato_cliente']    ?? '',
                // para nova OS o serviço a ser executado pode vir vazio
                'servico_executado' => $_POST['servico_executado'] ?? '',
                'valor'             => ($_POST['valor'] ?? '') !== '' ? $_POST['valor'] : null,
                'status'            => $_POST['status']            ?? 'ordem_aberta',
                'data_abertura'     => $_POST['data_abertura']     ?? date('Y-m-d'),
                'data_fechamento'   => ($_POST['data_fechamento'] ?? '') !== '' ? $_POST['data_fechamento'] : null,
            ];
            if(
                $dados['nome_cliente'] &&
                $dados['modelo_veiculo'] &&
                $dados['marca_veiculo'] &&
                $dados['placa'] &&
                $dados['relato_cliente']
            )   {
                criarOrdem($pdo, $dados);
            }
        }
        header('Location:index.php?action=list');
        exit;

    case 'edit':
        // aqui vamos carregar uma OS específica e mostrar o formulário preenchido
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        
        //buscar OS no banco
        $os = buscarOrdemPorId($pdo, $id);

        if(!$os){
            // se não encontrar volta para listagem
            header('Location:index.php?action=list');
            exit;
        }

        // reaproveita o mesmo form mas agora com a OS preenchida
        require __DIR__ . '/views/ordens/form.php';
        
        break;

    case 'update':
        // aqui vamos tratar o POST de atualização da OS
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        
        if($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0){
            $dados = [
            'nome_cliente'      => $_POST['nome_cliente']      ?? '',
            'modelo_veiculo'    => $_POST['modelo_veiculo']    ?? '',
            'marca_veiculo'     => $_POST['marca_veiculo']     ?? '',
            'placa'             => $_POST['placa']             ?? '',
            'relato_cliente'    => $_POST['relato_cliente']    ?? '',
            'servico_executado' => $_POST['servico_executado'] ?? '',
            'valor'             => ($_POST['valor'] ?? '') !== '' ? $_POST['valor'] : null,
            'status'            => $_POST['status']            ?? 'ordem_aberta',
            'data_abertura'     => $_POST['data_abertura']     ?? date('Y-m-d'),
            'data_fechamento'   => ($_POST['data_fechamento'] ?? '') !== '' ? $_POST['data_fechamento'] : null,                            
            ];

            atualizarOrdem($pdo, $id, $dados);
        }
        header('Location:index.php?action=list');       
        exit;

    case 'delete':
        // aqui vamos excluir uma OS
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        
        if($id > 0){
            excluirOrdem($pdo, $id);
        }
        header('Location:index.php?action=list');
        exit;

    default:
        // se vier algo desconhecido, manda pra list
        header('Location: index.php?action=list');
        exit;
}