<?php
// Função para calcular o valor total do estoque de um produto
function calcularValorTotal($quantidade, $precoUnitario) {
    return $quantidade * $precoUnitario;
}

// Função para exibir a lista de produtos usando estrutura de repetição
function exibirEstoque($produtos) {
    echo "=== RELATÓRIO DE ESTOQUE ===\n";
    
    // Estrutura de repetição foreach para percorrer o array de produtos
    foreach ($produtos as $produto) {
        $total = calcularValorTotal($produto['qtd'], $produto['preco']);
        echo "Produto: {$produto['nome']} | Qtd: {$produto['qtd']} | Preço Unitário: R$ " . number_format($produto['preco'], 2, ',', '.') . " | Total: R$ " . number_format($total, 2, ',', '.') . "\n";
    }
}

// Dados de exemplo simulando um cadastro simples
$estoque = [
    ["nome" => "Caderno Universitário", "qtd" => 15, "preco" => 22.50],
    ["nome" => "Caneta Esferográfica Azul", "qtd" => 120, "preco" => 2.00],
    ["nome" => "Mochila Escolar", "qtd" => 8, "preco" => 149.90]
];

// Execução da função principal
exibirEstoque($estoque);
?>
