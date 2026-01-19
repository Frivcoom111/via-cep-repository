<?php
$cep = $_GET['cep'] ?? NULL;

if (!empty($cep)) {
    $urlViaCep = "https://viacep.com.br/ws/$cep/json/";
    $endereco = json_decode(file_get_contents($urlViaCep));
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Busca CEP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold text-primary">🔎 Buscador de CEP</h1>
            <p class="text-muted">Digite o CEP para consultar o endereço pelo ViaCEP</p>
        </div>

        <div class="card shadow-sm mx-auto" style="max-width: 500px;">
            <div class="card-body">
                <form method="GET" class="d-flex flex-column gap-3">
                    <div>
                        <label for="cep" class="form-label fw-semibold">CEP</label>
                        <input
                            type="number"
                            id="cep"
                            name="cep"
                            class="form-control"
                            placeholder="Ex: 01001000"
                            value="<?= htmlspecialchars($cep ?? '') ?>"
                            required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Buscar Endereço</button>
                </form>
            </div>
        </div>

        <?php if (!empty($endereco) && empty($endereco->erro)) { ?>
            <div class="mt-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Resultado da Busca</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>CEP</th>
                                    <th>Logradouro</th>
                                    <th>Bairro</th>
                                    <th>Localidade</th>
                                    <th>UF</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?= $endereco->cep ?></td>
                                    <td><?= $endereco->logradouro ?></td>
                                    <td><?= $endereco->bairro ?></td>
                                    <td><?= $endereco->localidade ?></td>
                                    <td><?= $endereco->uf ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php } elseif (!empty($cep) && !empty($endereco->erro)) { ?>
            <div class="alert alert-danger mt-4 text-center" role="alert">
                ⚠️ CEP não encontrado. Verifique e tente novamente.
            </div>
        <?php } ?>
    </div>

    <script src="https:/