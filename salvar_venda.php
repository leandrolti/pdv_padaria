<?php
require 'conexao.php';
header('Content-Type: application/json; charset=utf-8');

$dados = json_decode(file_get_contents('php://input'), true);

if (!$dados || empty($dados['itens']) || empty($dados['forma_pagamento'])) {
    echo json_encode(['sucesso' => false, 'erro' => 'Carrinho vazio ou forma de pagamento não informada.']);
    exit;
}

try {
    $pdo->beginTransaction();

    $totalVenda = 0;
    $itensValidados = [];

    $stmtBusca = $pdo->prepare("SELECT id, nome, preco, estoque FROM produtos WHERE id = ? FOR UPDATE");

    foreach ($dados['itens'] as $item) {
        $prodId = (int) $item['id'];
        $qtd = (float) $item['quantidade'];

        if ($qtd <= 0) {
            throw new Exception("Quantidade inválida para o produto.");
        }

        $stmtBusca->execute([$prodId]);
        $produto = $stmtBusca->fetch();

        if (!$produto) {
            throw new Exception("Produto não encontrado.");
        }

        if ($produto['estoque'] < $qtd) {
            throw new Exception("Estoque insuficiente para: {$produto['nome']} (Disponível: {$produto['estoque']}).");
        }

        $subtotal = round($produto['preco'] * $qtd, 2);
        $totalVenda += $subtotal;

        $itensValidados[] = [
            'produto_id' => $prodId,
            'quantidade' => $qtd,
            'preco_unitario' => $produto['preco'],
            'subtotal' => $subtotal
        ];
    }

    // Inserir a venda
    $stmtVenda = $pdo->prepare("INSERT INTO vendas (valor_total, forma_pagamento, data_venda) VALUES (?, ?, ?)");
    $stmtVenda->execute([$totalVenda, $dados['forma_pagamento'], date('Y-m-d H:i:s')]);
    $vendaId = $pdo->lastInsertId();

    // Inserir itens e baixar estoque
    $stmtItem = $pdo->prepare("INSERT INTO itens_venda (venda_id, produto_id, quantidade, preco_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
    $stmtBaixa = $pdo->prepare("UPDATE produtos SET estoque = estoque - ? WHERE id = ?");

    foreach ($itensValidados as $iv) {
        $stmtItem->execute([$vendaId, $iv['produto_id'], $iv['quantidade'], $iv['preco_unitario'], $iv['subtotal']]);
        $stmtBaixa->execute([$iv['quantidade'], $iv['produto_id']]);
    }

    $pdo->commit();
    echo json_encode(['sucesso' => true, 'venda_id' => $vendaId]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
}