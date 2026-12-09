<?php
require 'conexao.php';

// Resumo de vendas de hoje
$hoje = date('Y-m-d');
$stmtResumo = $pdo->prepare("SELECT COUNT(*) as qtd, COALESCE(SUM(valor_total), 0) as total FROM vendas WHERE DATE(data_venda) = ?");
$stmtResumo->execute([$hoje]);
$resumo = $stmtResumo->fetch();

// Lista de produtos disponíveis
$produtos = $pdo->query("SELECT * FROM produtos ORDER BY nome ASC")->fetchAll();

require 'header.php';
?>

<!-- Cards de Resumo do Dia -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase mb-1 opacity-75">Total Vendido Hoje</h6>
                    <h2 class="mb-0 fw-bold">R$ <?= number_format($resumo['total'], 2, ',', '.') ?></h2>
                </div>
                <i class="bi bi-cash-stack fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase mb-1 opacity-75">Vendas Realizadas Hoje</h6>
                    <h2 class="mb-0 fw-bold"><?= $resumo['qtd'] ?></h2>
                </div>
                <i class="bi bi-bag-check fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- PDV -->
<div class="row g-4">
    <!-- Seleção de Produto -->
    <div class="col-md-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-plus-circle text-primary"></i> Adicionar Item ao Caixa
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Produto</label>
                    <select id="selectProduto" class="form-select form-select-lg" onchange="atualizarInfoProduto()">
                        <option value="">Selecione um produto...</option>
                        <?php foreach ($produtos as $p): ?>
                            <option value="<?= $p['id'] ?>"
                                    data-nome="<?= htmlspecialchars($p['nome']) ?>"
                                    data-preco="<?= $p['preco'] ?>"
                                    data-tipo="<?= $p['tipo_venda'] ?>"
                                    data-estoque="<?= $p['estoque'] ?>"
                                    <?= $p['estoque'] <= 0 ? 'disabled' : '' ?>>
                                <?= htmlspecialchars($p['nome']) ?> - R$ <?= number_format($p['preco'], 2, ',', '.') ?>/<?= $p['tipo_venda'] ?>
                                <?= $p['estoque'] <= 0 ? ' [ESGOTADO]' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="infoProduto" class="alert alert-light border d-none mb-3">
                    <small class="text-muted d-block">Estoque disponível: <strong id="lblEstoque"></strong></small>
                    <small class="text-muted d-block">Preço: <strong id="lblPreco"></strong></small>
                </div>

                <div class="mb-4">
                    <label class="form-label" id="lblQtd">Quantidade</label>
                    <input type="number" id="inputQtd" class="form-control form-control-lg" value="1" min="0.001" step="1">
                    <div class="form-text" id="dicaPeso"></div>
                </div>

                <div class="d-grid">
                    <button type="button" class="btn btn-primary btn-lg" onclick="adicionarItem()">
                        <i class="bi bi-cart-plus"></i> Adicionar ao Carrinho
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Carrinho e Finalização -->
    <div class="col-md-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cart3"></i> Cupom / Carrinho Atual</span>
                <button class="btn btn-sm btn-outline-danger" onclick="limparCarrinho()">Limpar</button>
            </div>
            <div class="card-body d-flex flex-column">
                <div class="table-responsive flex-grow-1" style="min-height: 200px;">
                    <table class="table table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th>Qtd</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="tabelaCarrinho">
                            <tr><td colspan="4" class="text-center text-muted py-4">Nenhum item adicionado.</td></tr>
                        </tbody>
                    </table>
                </div>

                <hr>

                <div class="row align-items-center g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Forma de Pagamento</label>
                        <select id="formaPagamento" class="form-select">
                            <option value="Dinheiro">Dinheiro</option>
                            <option value="PIX">PIX</option>
                            <option value="Cartão de Débito">Cartão de Débito</option>
                            <option value="Cartão de Crédito">Cartão de Crédito</option>
                        </select>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <span class="text-muted d-block">Total a Pagar</span>
                        <h2 class="text-success fw-bold mb-0" id="totalVenda">R$ 0,00</h2>
                    </div>
                </div>

                <div class="d-grid mt-3">
                    <button type="button" id="btnFinalizar" class="btn btn-success btn-lg" onclick="finalizarVenda()" disabled>
                        <i class="bi bi-check-lg"></i> Finalizar Venda
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let carrinho = [];

function formatarMoeda(valor) {
    return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

function atualizarInfoProduto() {
    const select = document.getElementById('selectProduto');
    const opt = select.options[select.selectedIndex];
    const infoBox = document.getElementById('infoProduto');
    const inputQtd = document.getElementById('inputQtd');
    const dicaPeso = document.getElementById('dicaPeso');

    if (!opt.value) {
        infoBox.classList.add('d-none');
        return;
    }

    const tipo = opt.dataset.tipo;
    const preco = parseFloat(opt.dataset.preco);
    const estoque = parseFloat(opt.dataset.estoque);

    infoBox.classList.remove('d-none');
    document.getElementById('lblEstoque').innerText = (tipo === 'KG' ? estoque.toFixed(3) : estoque) + ' ' + tipo;
    document.getElementById('lblPreco').innerText = formatarMoeda(preco) + ' / ' + tipo;

    if (tipo === 'KG') {
        document.getElementById('lblQtd').innerText = 'Peso (em KG)';
        inputQtd.step = '0.001';
        inputQtd.value = '0.250';
        dicaPeso.innerText = 'Ex: digite 0.250 para 250 gramas';
    } else {
        document.getElementById('lblQtd').innerText = 'Quantidade (Unidades)';
        inputQtd.step = '1';
        inputQtd.value = '1';
        dicaPeso.innerText = '';
    }
}

function adicionarItem() {
    const select = document.getElementById('selectProduto');
    const opt = select.options[select.selectedIndex];
    const qtd = parseFloat(document.getElementById('inputQtd').value);

    if (!opt.value) {
        alert('Selecione um produto!');
        return;
    }
    if (isNaN(qtd) || qtd <= 0) {
        alert('Informe uma quantidade válida!');
        return;
    }

    const id = parseInt(opt.value);
    const nome = opt.dataset.nome;
    const preco = parseFloat(opt.dataset.preco);
    const tipo = opt.dataset.tipo;
    const estoque = parseFloat(opt.dataset.estoque);

    const existente = carrinho.find(i => i.id === id);
    const novaQtd = existente ? existente.quantidade + qtd : qtd;

    if (novaQtd > estoque) {
        alert(`Estoque insuficiente! Disponível: ${estoque} ${tipo}`);
        return;
    }

    if (existente) {
        existente.quantidade = novaQtd;
        existente.subtotal = existente.quantidade * preco;
    } else {
        carrinho.push({ id, nome, preco, tipo, quantidade: qtd, subtotal: qtd * preco });
    }

    renderizarCarrinho();
}

function removerItem(index) {
    carrinho.splice(index, 1);
    renderizarCarrinho();
}

function limparCarrinho() {
    carrinho = [];
    renderizarCarrinho();
}

function renderizarCarrinho() {
    const tbody = document.getElementById('tabelaCarrinho');
    const btnFinalizar = document.getElementById('btnFinalizar');
    let total = 0;

    if (carrinho.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">Nenhum item adicionado.</td></tr>';
        document.getElementById('totalVenda').innerText = 'R$ 0,00';
        btnFinalizar.disabled = true;
        return;
    }

    tbody.innerHTML = '';
    carrinho.forEach((item, index) => {
        total += item.subtotal;
        const qtdFormatada = item.tipo === 'KG' ? item.quantidade.toFixed(3) : item.quantidade;
        tbody.innerHTML += `
            <tr>
                <td>${item.nome}</td>
                <td>${qtdFormatada} ${item.tipo}</td>
                <td><strong>${formatarMoeda(item.subtotal)}</strong></td>
                <td class="text-end">
                    <button class="btn btn-sm btn-link text-danger p-0" onclick="removerItem(${index})">
                        <i class="bi bi-x-circle"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    document.getElementById('totalVenda').innerText = formatarMoeda(total);
    btnFinalizar.disabled = false;
}

async function finalizarVenda() {
    const formaPagamento = document.getElementById('formaPagamento').value;
    const btn = document.getElementById('btnFinalizar');
    btn.disabled = true;
    btn.innerText = 'Processando...';

    try {
        const resp = await fetch('salvar_venda.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                forma_pagamento: formaPagamento,
                itens: carrinho.map(i => ({ id: i.id, quantidade: i.quantidade }))
            })
        });

        const resultado = await resp.json();

        if (resultado.sucesso) {
            alert(`Venda #${resultado.venda_id} realizada com sucesso!`);
            window.location.reload();
        } else {
            alert('Erro: ' + resultado.erro);
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-lg"></i> Finalizar Venda';
        }
    } catch (err) {
        alert('Erro de comunicação com o servidor.');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Finalizar Venda';
    }
}
</script>

<?php require 'footer.php'; ?>