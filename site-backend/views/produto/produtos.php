<?php
include '../../db.php';

/* =====================
   CADASTRAR PRODUTO
===================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = $_POST['nome'];
    $valor = $_POST['valor_produto'];

    $sql = "INSERT INTO Produto (nome, valor_produto) VALUES (?, ?)";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param("sd", $nome, $valor);
    $stmt->execute();

    header("Location: produtos.php?criado=1");
    exit;
}

/* =====================
   LISTAR PRODUTOS
===================== */
$result = $connect->query("SELECT * FROM Produto");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Produtos - LojaInfoWeb</title>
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
                <a class="nav-link active" href="produtos.php">Produtos</a>
                <a class="nav-link" href="../pedido/pedidos.php">Pedidos</a>
            </div>
        </div>
    </nav>

    <main class="container container-principal my-auto py-4">
        <div class="card shadow-sm p-4">

            <h1 class="titulo mb-3">Gerenciar Produtos</h1>
            <p class="text-muted mb-4">Cadastre novos itens ou gerencie os produtos disponíveis no estoque.</p>

            <!-- MENSAGENS -->
            <?php if (isset($_GET['erro']) && $_GET['erro'] === 'em_uso'): ?>
                <div class="alert alert-danger">
                    ⚠ Este produto está vinculado a um pedido e não pode ser excluído.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['excluido'])): ?>
                <div class="alert alert-success">
                    ✅ Produto excluído com sucesso.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['criado'])): ?>
                <div class="alert alert-success">
                    ✅ Produto cadastrado com sucesso.
                </div>
            <?php endif; ?>

            <!-- FORM CADASTRO -->
            <div class="card bg-light mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3" style="color: #447758; font-weight: bold;">Adicionar Produto</h5>
                    <form method="post" class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label">Nome</label>
                            <input type="text" name="nome" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Valor (R$)</label>
                            <input type="number" step="0.01" name="valor_produto" class="form-control" required>
                        </div>

                        <div class="col-md-2 d-grid">
                            <button class="btn btn-salvar">Salvar</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- TABELA -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Valor</th>
                            <th style="width: 180px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($p = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td><?= htmlspecialchars($p['nome']) ?></td>
                                <td>R$ <?= number_format($p['valor_produto'], 2, ',', '.') ?></td>
                                <td>
                                    <a href="editar-produto.php?id=<?= $p['id'] ?>"
                                       class="btn btn-warning btn-sm">Editar</a>

                                    <a href="excluir-produto.php?id=<?= $p['id'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Deseja realmente excluir este produto?')">
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">Nenhum produto cadastrado.</td>
                        </tr>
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