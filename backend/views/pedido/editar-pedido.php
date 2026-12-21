<?php
include '../../db.php';

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    die("ID inválido");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produto_id  = $_POST['produto_id'];
    $data_pedido = $_POST['data_pedido'];
    $quantidade  = $_POST['quantidade'];
    $valor_total = $_POST['valor_total'];

    $stmt = $connect->prepare("
        UPDATE Pedido
        SET produto_id=?, data_pedido=?, quantidade=?, valor_total=?
        WHERE id=?
    ");
    $stmt->bind_param("isidi", $produto_id, $data_pedido, $quantidade, $valor_total, $id);
    $stmt->execute();

    header("Location: /admin/views/pedido/pedidos.php");
    exit;
}

$stmt = $connect->prepare("SELECT * FROM Pedido WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();

if (!$pedido) {
    die("Pedido não encontrado");
}

$produtos = $connect->query("SELECT * FROM Produto");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cantina IFRN - Editar Pedido</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        body {
            min-height: 100vh;
            background-color: #0b0b0c;
            color: #f3f4f6;
            display: flex;
            flex-direction: column;
        }
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 60px;
            border-bottom: 1px solid #222327;
            background-color: #0b0b0c;
        }
        .logo {
            font-size: 24px;
            font-weight: 700;
            font-style: italic;
            color: #ffffff;
            text-decoration: none;
            letter-spacing: 0.5px;
        }
        .logo span {
            color: #ffc107;
        }
        nav {
            display: flex;
            align-items: center;
            gap: 28px;
        }
        nav a {
            color: #d1d5db;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: color 0.2s;
        }
        nav a:hover, nav a.ativo {
            color: #ffc107;
        }
        .btn-top {
            background: #ffc107;
            color: #111827 !important;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 700 !important;
        }
        .btn-top:hover {
            background: #ffca2c;
        }
        .container {
            max-width: 650px;
            width: 92%;
            margin: 50px auto;
            background: #141518;
            padding: 36px;
            border-radius: 14px;
            border: 1px solid #26272c;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.45);
        }
        .eyebrow {
            color: #ffc107;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }
        h2 {
            color: #ffffff;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 6px;
        }
        h2 em {
            color: #ffc107;
            font-style: italic;
            font-weight: 600;
        }
        p.subtitulo {
            color: #9ca3af;
            font-size: 0.95rem;
            margin-bottom: 28px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #d1d5db;
            font-size: 0.9rem;
        }
        select,
        input[type="date"],
        input[type="number"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #353740;
            border-radius: 8px;
            font-size: 1rem;
            background-color: #0f1013;
            color: #ffffff;
            transition: border-color 0.2s;
        }
        select:focus,
        input:focus {
            outline: none;
            border-color: #ffc107;
        }
        .acoes {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: transform 0.2s ease, background-color 0.2s ease;
        }
        .btn:hover {
            transform: translateY(-1px);
        }
        .btn-primary {
            background-color: #ffc107;
            color: #111827;
        }
        .btn-primary:hover {
            background-color: #ffca2c;
        }
        .btn-secondary {
            background-color: transparent;
            color: #d1d5db;
            border: 1px solid #353740;
        }
        .btn-secondary:hover {
            background-color: #1c1d22;
            color: #ffffff;
        }
        footer {
            border-top: 1px solid #222327;
            color: #6b7280;
            text-align: center;
            padding: 18px;
            font-size: 0.85rem;
            margin-top: auto;
        }
        @media (max-width: 768px) {
            header {
                padding: 20px 24px;
                flex-wrap: wrap;
                gap: 16px;
            }
            .container {
                padding: 24px;
            }
        }
    </style>
</head>
<body>
    <header>
        <a href="/" class="logo">Cantina <span>IFRN</span></a>
        <nav>
            <a href="/">Início</a>
            <a href="/admin/views/produto/produtos.php">Cardápio</a>
            <a href="/admin/views/pedido/pedidos.php" class="ativo">Pedidos</a>
            <a href="/admin/views/pedido/pedidos.php" class="btn-top">Gerenciar</a>
        </nav>
    </header>

    <div class="container">
        <div class="eyebrow">Painel Administrativo</div>
        <h2>Editar <em>Pedido</em></h2>
        <p class="subtitulo">Altere o item, a data ou a quantidade do pedido selecionado.</p>

        <form method="post">
            <div class="form-group">
                <label for="produto_id">Produto</label>
                <select id="produto_id" name="produto_id" required onchange="calcularTotal()">
                    <?php while ($p = $produtos->fetch_assoc()): ?>
                        <option value="<?= $p['id'] ?>"
                                data-preco="<?= $p['valor_produto'] ?>"
                                <?= $p['id'] == $pedido['produto_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nome']) ?> (R$ <?= number_format($p['valor_produto'], 2, ',', '.') ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="data_pedido">Data do Pedido</label>
                <input type="date" id="data_pedido" name="data_pedido"
                       value="<?= htmlspecialchars($pedido['data_pedido']) ?>" required>
            </div>

            <div class="form-group">
                <label for="quantidade">Quantidade</label>
                <input type="number" id="quantidade" name="quantidade" min="1"
                       value="<?= htmlspecialchars($pedido['quantidade']) ?>" required oninput="calcularTotal()">
            </div>

            <div class="form-group">
                <label for="valor_total">Valor Total (R$)</label>
                <input type="number" step="0.01" id="valor_total" name="valor_total"
                       value="<?= htmlspecialchars($pedido['valor_total']) ?>" required>
            </div>

            <div class="acoes">
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                <a href="/admin/views/pedido/pedidos.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>

    <footer>Cantina IFRN © 2026 - Sistema de Gestão de Lanches e Pedidos</footer>

    <script>
        function calcularTotal() {
            const select = document.getElementById('produto_id');
            const opcao = select.options[select.selectedIndex];
            const preco = parseFloat(opcao.getAttribute('data-preco')) || 0;
            const qtd = parseInt(document.getElementById('quantidade').value) || 0;
            document.getElementById('valor_total').value = (preco * qtd).toFixed(2);
        }
    </script>
</body>
</html>