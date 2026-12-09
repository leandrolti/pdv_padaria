<?php
require 'conexao.php';

$mensagem = '';
$tipoAlerta = 'success';

// Excluir produto
if (isset($_GET['excluir'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
        $stmt->execute([(int)$_GET['excluir']]);
        $mensagem = "Produto excluído com sucesso!";
    } catch (PDOException $e) {
        $mensagem = "Não é possível excluir este produto pois ele já possui vendas registradas.";
        $tipoAlerta = 'danger';
    }
}

// Salvar (Criar ou Editar) e Repor Estoque (Fornada)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'salvar') {
        $id = $_POST['id'] ?? '';
        $nome = trim($_POST['nome']);
        $tipo_venda = $_POST['tipo_venda'];
        $preco = (float) str_replace(',', '.', $_POST['preco']);
        $estoque = (float) str_replace(',', '.', $_POST['estoque']);

        if ($id === '') {
            $stmt = $pdo->prepare("INSERT INTO produtos (nome, tipo_venda, preco, estoque) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nome, $tipo_venda, $preco, $estoque]);
            $mensagem = "Produto cadastrado com sucesso!";
        } else {
            $stmt = $pdo->prepare("UPDATE produtos SET nome = ?, tipo_venda = ?, preco = ?, estoque = ? WHERE id = ?");
            $stmt->execute([$nome, $tipo_venda, $preco, $estoque, (int)$id]);
            $mensagem = "Produto atualizado com sucesso!";
        }
    } elseif ($acao === 'repor') {
        $id = (int) $_POST['id'];
        $qtd_repor = (float) str_replace(',', '.', $_POST['qtd_repor']);
        if ($qtd_repor > 0) {
            $stmt = $pdo->prepare("UPDATE produtos SET estoque = estoque + ? WHERE id = ?");
            $stmt->execute([$qtd_repor, $id]);
            $mensagem = "Estoque atualizado (fornada adicionada)!";
        }
    }
}

// Carregar produto para edição, se solicitado
$editando = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->execute([(int)$_GET['editar']]);
    $editando = $stmt->fetch();
}

// Listar todos os produtos
$produtos = $pdo->query("SELECT * FROM produtos ORDER BY nome ASC")->fetchAll();

require 'header.php';
?>

<?php if ($mensagem): ?>
    <div class="alert alert-<?= $tipoAlerta ?> alert-dismissible fade show">
        <?= htmlspecialchars($mensagem) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Formulário de Cadastro / Edição -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">
                <?= $editando ? 'Editar Produto' : 'Novo Produto' ?>
            </div>
            <div class="card-body">
                <form method="POST" action="produtos.php">
                    <input type="hidden" name="acao" value="salvar">
                    <input type="hidden" name="id" value="<?= $editando['id'] ?? '' ?>">

                    <div class="mb-3">
                        <label class="form-label">Nome do Produto</label>
                        <input type="text" name="nome" class="form-control" required
                               value="<?= htmlspecialchars($editando['nome'] ?? '') ?>" placeholder="Ex: Pão de Queijo">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipo de Venda</label>
                        <select name="tipo_venda" class="form-select">
                            <option value="UN" <?= ($editando['tipo_venda'] ?? '') === 'UN' ? 'selected' : '' ?>>Unidade (UN)</option>
                            <option value="KG" <?= ($editando['tipo_venda'] ?? '') === 'KG' ? 'selected' : '' ?>>Peso (KG)</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Preço (R$)</label>
                            <input type="number" step="0.01" min="0" name="preco" class="form-control" required
                                   value="<?= $editando['preco'] ?? '' ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Estoque Inicial</label>
                            <input type="number" step="0.001" min="0" name="estoque" class="form-control" required
                                   value="<?= $editando['estoque'] ?? '0' ?>">
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> <?= $editando ? 'Salvar Alterações' : 'Cadastrar Produto' ?>
                        </button>
                        <?php if ($editando): ?>
                            <a href="produtos.php" class="btn btn-outline-secondary">Cancelar Edição</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Lista de Produtos -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span>Estoque Atual</span>
                <span class="badge bg-secondary"><?= count($produtos) ?> itens</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produto</th>
                            <th>Preço</th>
                            <th>Estoque</th>
                            <th>+ Fornada / Repor</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $p): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($p['nome']) ?></strong>
                                <span class="badge bg-light text-dark border ms-1"><?= $p['tipo_venda'] ?></span>
                            </td>
                            <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                            <td>
                                <?php $qtd = $p['tipo_venda'] === 'UN' ? number_format($p['estoque'], 0, ',', '.') : number_format($p['estoque'], 3, ',', '.'); ?>
                                <span class="badge <?= $p['estoque'] <= 5 ? 'bg-danger' : 'bg-success' ?>">
                                    <?= $qtd ?> <?= $p['tipo_venda'] ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="produtos.php" class="d-flex gap-1" style="max-width: 150px;">
                                    <input type="hidden" name="acao" value="repor">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <input type="number" step="<?= $p['tipo_venda'] === 'KG' ? '0.001' : '1' ?>" min="0.001"
                                           name="qtd_repor" class="form-control form-control-sm" placeholder="Qtd" required>
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Somar ao estoque">+</button>
                                </form>
                            </td>
                            <td class="text-end">
                                <a href="produtos.php?editar=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="produtos.php?excluir=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Tem certeza que deseja excluir este produto?')" title="Excluir">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($produtos)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Nenhum produto cadastrado.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>