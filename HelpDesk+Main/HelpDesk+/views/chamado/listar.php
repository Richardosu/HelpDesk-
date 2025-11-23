<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Chamados</title>
</head>
<body>
    <h1>Chamados</h1>
    <table border="1">
        <tr>
            <th>Código</th>
            <th>BO</th>
            <th>Status</th>
            <th>Cliente</th>
            <th>Funcionário</th>
            <th>Data Abertura</th>
        </tr>
        <?php foreach ($chamados as $chamado): ?>
        <tr>
            <td><?= htmlspecialchars($chamado->codigo) ?></td>
            <td><?= htmlspecialchars($chamado->bo) ?></td>
            <td><?= htmlspecialchars($chamado->status) ?></td>
            <td><?= htmlspecialchars($chamado->id_cliente) ?></td>
            <td><?= htmlspecialchars($chamado->id_funcionario) ?></td>
            <td><?= htmlspecialchars($chamado->data_abertura) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
