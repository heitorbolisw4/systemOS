<?php require __DIR__ . '/../layout/header.php'; ?>

<?php
// se $os for null → criação; se for array → edição (depois)
$isEdit = isset($os) && $os !== null;
$actionUrl = $isEdit
    ? 'index.php?action=update&id=' . $os['id']
    : 'index.php?action=store';
?>

<h2><?= $isEdit ? 'Editar Ordem de Serviço #' . htmlspecialchars($os['id']) : 'Nova Ordem de Serviço' ?></h2>

<form method="post" action="<?= $actionUrl ?>">
    <label>Nome do cliente:</label>
    <input type="text" name="nome_cliente"
           value="<?= $isEdit ? htmlspecialchars($os['nome_cliente']) : '' ?>"
           required>

    <label>Modelo do veículo:</label>
    <input type="text" name="modelo_veiculo"
           value="<?= $isEdit ? htmlspecialchars($os['modelo_veiculo']) : '' ?>"
           required>

    <label>Marca do veículo:</label>
    <input type="text" name="marca_veiculo"
           value="<?= $isEdit ? htmlspecialchars($os['marca_veiculo']) : '' ?>"
           required>

    <label>Placa:</label>
    <input type="text" name="placa"
           value="<?= $isEdit ? htmlspecialchars($os['placa']) : '' ?>"
           required>

    <label>Relato do cliente:</label>
    <textarea name="relato_cliente" required><?= $isEdit ? htmlspecialchars($os['relato_cliente']) : '' ?></textarea>

    <label>Serviço executado:</label>
    <textarea name="servico_executado"><?= $isEdit ? htmlspecialchars($os['servico_executado'] ?? '') : '' ?></textarea>

    <label>Valor (R$):</label>
    <input type="number" step="0.01" name="valor"
           value="<?= $isEdit && $os['valor'] !== null ? htmlspecialchars($os['valor']) : '' ?>">

    <label>Status:</label>
    <?php
    $statusAtual = $isEdit ? $os['status'] : 'ordem_aberta';
    ?>
    <select name="status">
        <option value="ordem_aberta"   <?= $statusAtual === 'ordem_aberta'   ? 'selected' : '' ?>>Ordem aberta</option>
        <option value="em_andamento"   <?= $statusAtual === 'em_andamento'   ? 'selected' : '' ?>>Em andamento</option>
        <option value="ordem_concluida"<?= $statusAtual === 'ordem_concluida'? 'selected' : '' ?>>Ordem concluída</option>
    </select>

    <label>Data de abertura:</label>
    <input type="date" name="data_abertura"
           value="<?= $isEdit ? htmlspecialchars($os['data_abertura']) : date('Y-m-d') ?>"
           required>

    <label>Data de fechamento:</label>
    <input type="date" name="data_fechamento"
           value="<?= $isEdit && $os['data_fechamento'] ? htmlspecialchars($os['data_fechamento']) : '' ?>">

    <button type="submit">
        <?= $isEdit ? 'Salvar alterações' : 'Cadastrar OS' ?>
    </button>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>
