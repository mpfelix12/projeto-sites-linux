<?php
include '../../db.php';

// Verifica banco de dados correto
$database = $connect->query("SELECT DATABASE()")->fetch_row()[0];
if ($database !== 'loja_db') {
    die("Erro: Conectado no banco errado: $database");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'adicionar') {
    $nome        = trim($_POST['nome'] ?? '');
    $produto_id  = isset($_POST['produto_id']) ? (int) $_POST['produto_id'] : 0;
    $data_pedido = $_POST['data_pedido'] ?? '';
    $quantidade  = isset($_POST['quantidade']) ? (int) $_POST['quantidade'] : 0;
    $valor_total = isset($_POST['valor_total']) ? (float) $_POST['valor_total'] : 0.0;

    // VALIDAÇÃO
    if ($nome === '') die("Informe o nome do pedido.");
    if ($produto_id <= 0) die("Selecione um produto válido.");
    if (!$data_pedido) die("Informe a data do pedido.");
    if ($quantidade <= 0) die("Informe uma quantidade válida.");
    if ($valor_total <= 0) die("Informe um valor total válido.");

    $stmt = $connect->prepare("
        INSERT INTO Pedido (nome, produto_id, data_pedido, quantidade, valor_total)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sisid", $nome, $produto_id, $data_pedido, $quantidade, $valor_total);
    $stmt->execute();

    header("Location: pedidos.php?criado=1");
    exit;
}

if (isset($_GET['excluir_id'])) {
    $id = (int) $_GET['excluir_id'];
    if ($id > 0) {
        $stmt = $connect->prepare("DELETE FROM Pedido WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: pedidos.php?excluido=1");
        exit;
    }
}

$result = $connect->query("
    SELECT Pedido.*, Produto.nome AS nome_produto
    FROM Pedido
    JOIN Produto ON Pedido.produto_id = Produto.id
    ORDER BY Pedido.data_pedido DESC
");

$produtos_result = $connect->query("SELECT * FROM Produto ORDER BY nome ASC");
$produtos = [];
while ($p = $produtos_result->fetch_assoc()) {
    $produtos[] = $p;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Pedidos - LojaInfoWeb</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f5ff;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #57df8b;
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
        }

        .container-principal {
            max-width: 1100px;
        }

        .titulo {
            color: #57df8b;
            font-weight: bold;
        }

        .card {
            border: none;
            border-radius: 14px;
        }

        .table {
            background-color: white;
        }

        .table thead {
            background-color: #447758;
            color: white;
        }

        .btn-salvar {
            background-color: #447758;
            color: white;
            border: none;
        }

        .btn-salvar:hover {
            background-color: #355e45;
            color: white;
        }

        footer {
            background-color: #f16f3b;
            color: white;
            padding: 18px;
            text-align: center;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container container-principal">
            <a class="navbar-brand" href="../../../site-frontend/index.php">🛒 LojaInfoWeb</a>

            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="../../../site-frontend/index.php">Início</a>
                <a class="nav-link" href="../produto/produtos.php">Produtos</a>
                <a class="nav-link active" href="pedidos.php">Pedidos</a>
            </div>
        </div>
    </nav>

    <main class="container container-principal my-auto py-4">
        <div class="card shadow-sm p-4">

            <h1 class="titulo mb-3">Gerenciar Pedidos</h1>
            <p class="text-muted mb-4">Registre novos pedidos ou acompanhe as movimentações cadastradas.</p>

            <!-- MENSAGENS -->
            <?php if (isset($_GET['excluido'])): ?>
                <div class="alert alert-success">✅ Pedido excluído com sucesso.</div>
            <?php endif; ?>
            <?php if (isset($_GET['criado'])): ?>
                <div class="alert alert-success">✅ Pedido cadastrado com sucesso.</div>
            <?php endif; ?>

            <!-- FORM ADICIONAR PEDIDO -->
            <div class="card bg-light mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3" style="color: #447758; font-weight: bold;">Adicionar Pedido</h5>
                    <form method="post" class="row g-3">
                        <input type="hidden" name="acao" value="adicionar">

                        <div class="col-md-6">
                            <label class="form-label">Nome do Pedido</label>
                            <input type="text" name="nome" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Produto</label>
                            <select name="produto_id" class="form-select" required>
                                <option value="">Selecione um produto</option>
                                <?php foreach ($produtos as $p): ?>
                                    <option value="<?= $p['id'] ?>">
                                        <?= htmlspecialchars($p['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Data do Pedido</label>
                            <input type="date" name="data_pedido" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Quantidade</label>
                            <input type="number" name="quantidade" class="form-control" min="1" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Valor Total (R$)</label>
                            <input type="number" step="0.01" name="valor_total" class="form-control" min="0.01" required>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-salvar">Salvar Pedido</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- TABELA DE PEDIDOS -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Produto</th>
                            <th>Data</th>
                            <th>Quantidade</th>
                            <th>Valor Total</th>
                            <th style="width: 180px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['nome']) ?></td>
                                <td><?= htmlspecialchars($row['nome_produto']) ?></td>
                                <td><?= $row['data_pedido'] ?></td>
                                <td><?= $row['quantidade'] ?></td>
                                <td>R$ <?= number_format($row['valor_total'], 2, ',', '.') ?></td>
                                <td>
                                    <a href="editar-pedido.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                    <a href="?excluir_id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                       onclick="return confirm('Deseja realmente excluir este pedido?')">Excluir</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center">Nenhum pedido cadastrado.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </main>

    <footer class="mt-auto">
        <p class="mb-0">
            LojaInfoWeb © 2026 - Sistema de Controle de Estoque
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>