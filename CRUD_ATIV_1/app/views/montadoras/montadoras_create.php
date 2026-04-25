<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Projeto Integrador • Nova Montadora</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>

    <div class="container">

        <div class="d-flex mt-5">

            <!-- CONTEÚDO -->
            <main class="flex-fill content">

                <!-- TÍTULO + VOLTAR -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0">Nova Montadora</h2>
                    <a href="<?= URL_BASE ?>/montadoras" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Voltar
                    </a>
                </div>

                <!-- CARD COM FORMULÁRIO -->
                <div class="card shadow-sm">
                    <div class="card-body p-4">

                        <form action="<?= URL_BASE ?>/montadoras/salvar" method="post">

                            <div class="row g-3">
                                <!-- Nome -->
                                <div class="col-md-6">
                                    <label for="nome" class="form-label">Nome</label>
                                    <input type="text" class="form-control" id="nome" name="nome" value="<?= $montadora['nome'] ?? '' ?>">
                                    <?php if (isset($erros['nome'])): ?>
                                        <div class="text-danger"><?= $erros['nome'] ?></div>
                                    <?php endif; ?>
                                </div>

                                <!-- País -->
                                <div class="col-md-6">
                                    <label for="pais" class="form-label">País</label>
                                    <input type="text" class="form-control" id="pais" name="pais" value="<?= $montadora['pais'] ?? '' ?>">
                                    <?php if (isset($erros['pais'])): ?>
                                        <div class="text-danger"><?= $erros['pais'] ?></div>
                                    <?php endif; ?>
                                </div>

                                <!-- Ano de Fundação -->
                                <div class="col-md-6">
                                    <label for="anoFundacao" class="form-label">Ano de Fundação</label>
                                    <input type="number" class="form-control" id="anoFundacao" name="anoFundacao" value="<?= $montadora['anoFundacao'] ?? '' ?>">
                                    <?php if (isset($erros['anoFundacao'])): ?>
                                        <div class="text-danger"><?= $erros['anoFundacao'] ?></div>
                                    <?php endif; ?>
                                </div>

                                <!-- Website -->
                                <div class="col-md-6">
                                    <label for="website" class="form-label">Website</label>
                                    <input type="text" class="form-control" id="website" name="website" value="<?= $montadora['website'] ?? '' ?>">
                                </div>

                                <!-- Logo -->
                                <div class="col-md-6">
                                    <label for="logo" class="form-label">Logo (URL)</label>
                                    <input type="text" class="form-control" id="logo" name="logo" value="<?= $montadora['logo'] ?? '' ?>">
                                </div>
