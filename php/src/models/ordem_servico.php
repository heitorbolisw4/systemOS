<?php

// criar tabela

function createTable(PDO $pdo)
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS ordens_servico(
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome_cliente VARCHAR(100) NOT NULL,
        modelo_veiculo VARCHAR(100) NOT NULL,
        marca_veiculo VARCHAR(20) NOT NULL,
        placa VARCHAR(10) NOT NULL,
        relato_cliente TEXT NOT NULL,
        servico_executado TEXT NOT NULL,
        valor DECIMAL(10,2),
        status ENUM('ordem_aberta', 'em_andamento', 'ordem_concluida') DEFAULT 'ordem_aberta',
        data_abertura DATE NOT NULL,
        data_fechamento DATE NULL
        )
    ");
}
function listarOrdens(PDO $pdo): array
{
    $sql = "SELECT * FROM ordens_servico ORDER BY id DESC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(); // retorna array de OS
}
function criarOrdem(PDO $pdo, array $dados): void
{
    $sql = "INSERT INTO ordens_servico (
                nome_cliente,
                modelo_veiculo,
                marca_veiculo,
                placa,
                relato_cliente,
                servico_executado,
                valor,
                status,
                data_abertura,
                data_fechamento
            ) VALUES (
                :nome_cliente,
                :modelo_veiculo,
                :marca_veiculo,
                :placa,
                :relato_cliente,
                :servico_executado,
                :valor,
                :status,
                :data_abertura,
                :data_fechamento
            )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($dados);
}
function buscarOrdemPorId(PDO $pdo, int $id): ?array
{
    $sql = "SELECT * FROM ordens_servico WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $os = $stmt->fetch();
    return $os ?: null; // retorna array ou null
}
function atualizarOrdem(PDO $pdo, int $id, array $dados): void
{
    $sql = "UPDATE ordens_servico
            SET nome_cliente      = :nome_cliente,
                modelo_veiculo    = :modelo_veiculo,
                marca_veiculo     = :marca_veiculo,
                placa             = :placa,
                relato_cliente    = :relato_cliente,
                servico_executado = :servico_executado,
                valor             = :valor,
                status            = :status,
                data_abertura     = :data_abertura,
                data_fechamento   = :data_fechamento
            WHERE id = :id";

    $dados['id'] = $id; // adiciona o id no array

    $stmt = $pdo->prepare($sql);
    $stmt->execute($dados);
}
function excluirOrdem(PDO $pdo, int $id): void
{
    $sql = "DELETE FROM ordens_servico WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
}

