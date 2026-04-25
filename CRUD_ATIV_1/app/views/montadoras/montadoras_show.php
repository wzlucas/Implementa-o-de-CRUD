<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Projeto Integrador • Dados da Montadora</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

    <div class="container py-5">

        <?php if (isset($montadora)): ?>
            <!-- TÍTULO + VOLTAR -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Detalhes da Montadora</h2>
                <a href="<?= URL_BASE ?>/montadoras" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Voltar para Lista
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- LOGO -->
                        <div class="col-md-4">
                            <div class="bg-light rounded d-flex align-items-center justify-content-center border" style="aspect-ratio: 1/1; overflow: hidden;">
                                <?php if (!empty($montadora['logo'])): ?>
                                    <img src="<?= $montadora['logo'] ?>" alt="<?= $montadora['nome'] ?>" class="img-fluid w-100 h-100" style="object-fit: contain;">
                                <?php else: ?>
                                    <div class="text-center text-muted">
                                        <i class="bi bi-building" style="font-size: 5rem;"></i>
                                        <p class="mb-0">Sem logo</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- INFO -->
                        <div class="col-md-8">
                            <div class="mb-3">
                                <h3 class="mb-0 text-primary"><?= $montadora['nome'] ?></h3>
                                <p class="text-muted"><i class="bi bi-geo-alt"></i> <?= $montadora['pais'] ?></p>
                            </div>

                            <hr class="my-4">

                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Ano de Fundação</small>
                                    <span class="fw-bold"><?= $montadora['ano_fundacao'] ?></span>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Website</small>
                                    <?php if (!empty($montadora['website'])): ?>
                                        <a href="<?= $montadora['website'] ?>" target="_blank" class="fw-bold"><?= $montadora['website'] ?></a>
                                    <?php else: ?>
                                        <span class="fw-bold">Não informado</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i> Montadora não encontrada.
                <div class="mt-3">
                    <a href="<?= URL_BASE ?>/montadoras" class="btn btn-warning">Voltar para Lista</a>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
