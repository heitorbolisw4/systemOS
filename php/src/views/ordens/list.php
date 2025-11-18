<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Lista de Ordens de Serviço</h2>

<?php if (empty($ordens)): ?>
    <p>Nenhuma OS cadastrada.</p>
<?php else: ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Veículo</th>
            <th>Placa</th>
            <th>Status</th>
            <th>Valor</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($ordens as $os): ?>
            <tr>
                <td><?= htmlspecialchars($os['id']) ?></td>
                <td><?= htmlspecialchars($os['nome_cliente']) ?></td>
                <td><?= htmlspecialchars($os['modelo_veiculo']) ?></td>
                <td><?= htmlspecialchars($os['placa']) ?></td>
                <td><?= htmlspecialchars($os['status']) ?></td>
                <td>
                    <?= $os['valor'] !== null ? number_format($os['valor'], 2, ',', '.') : '-' ?>
                </td>
                <td>
                    <a href="index.php?action=edit&id=<?= $os['id'] ?>">Editar</a>
                    <a href="index.php?action=delete&id=<?= $os['id'] ?>"
                       onclick="return confirm('Excluir OS #<?= $os['id'] ?>?')">
                        Excluir
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>
