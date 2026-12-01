# Exercício 3 — Simulador de Pedido

`simulador_pedido.php`: recebe cliente, produto, preço, quantidade e tipo de cliente (comum ou premium).

- **Desconto pelo valor da compra:** abaixo de R$ 200 não tem desconto; a partir de R$ 200 são 5%; a partir de R$ 500 são 10%. Cliente premium ganha mais 2%.
- **Resumo:** subtotal, percentual de desconto, valor do desconto e valor final, todos com 2 casas decimais.

| Teste | Resultado |
|---|---|
| 3 × R$ 50,00, comum | R$ 150,00, sem desconto |
| 2 × R$ 100,00, comum | 5% de desconto, total de R$ 190,00 |
| 2 × R$ 250,00, premium | 12% de desconto, total de R$ 440,00 |
