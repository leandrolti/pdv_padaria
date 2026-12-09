<?php
require 'conexao.php';

$dataFiltro = $_GET['data'] ?? date('Y-m-d');

$sql = "SELECT v.id, v.valor_total, v.forma_pagamento, v.data_venda,
        GROUP_CONCAT(CONCAT(p.nome, ' (', iv.quantidade, ' ', p.tipo_venda, ')') SEPARATOR ' | ') AS itens
        FROM vendas v
        LEFT JOIN itens_venda iv ON v.id = iv.venda_id
        LEFT JOIN produtos p ON iv.produto_id = p.id
        WHERE DATE(v.data_venda) = ?
        GROUP BY v.id, v.valor_total, v.forma_pagamento, v.data_venda
        ORDER BY v.data_venda DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$dataFiltro]);
$vendas = $stmt->fetchAll();

$totalDia = array_sum(array_column($vendas, 'valor_total'));

require 'header.php';
?>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="fw-bold"><i class="bi bi-receipt"></i> Histórico de Vendas</span>
        <form method="GET" class="d-flex align-items-center gap-2">
            <label class="form-label mb-0 small text-muted">Data:</label>
            <input type="date" name="data" class="form-control form-control-sm" value="<?= htmlspecialchars($dataFiltro) ?>">
            <button type="submit" class="btn btn-sm btn-primary">Filtrar</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Horário</th>
                    <th>Itens Vendidos</th>
                    <th>Pagamento</th>
                    <th class="text-end">Valor Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vendas as $v): ?>
                <tr>
                    <td><strong>#<?= $v['id'] ?></strong></td>
                    <td><?= date('H:i', strtotime($v['data_venda'])) ?></td>
                    <td><small class="text-muted"><?= htmlspecialchars($v['itens'] ?? '') ?></small></td>
                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($v['forma_pagamento']) ?></span></td>
                    <td class="text-end fw-bold text-success">R$ <?= number_format($v['valor_total'], 2, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($vendas)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Nenhuma venda encontrada para esta data.</td>
                </tr>
                <?php endif; ?>
            </tbody>
            <?php if (!empty($vendas)): ?>
            <tfoot class="table-light">
                <tr>
                    <td colspan="4" class="text-end fw-bold">Total do Período:</td>
                    <td class="text-end fw-bold text-success fs-5">R$ <?= number_format($totalDia, 2, ',', '.') ?></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>