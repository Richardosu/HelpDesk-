<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Criação de Chamado</title>
  <link rel="stylesheet" href="styleChamado.css">
</head>
<body>

  <nav>s
    <a href="../index.php">Home</a>
  </nav>

  <main class="container">
    <h1>Formulário de Criação de Chamado</h1>

    <section class="form-container">
      <!-- Lado esquerdo (visualização) -->
      <div class="display-box">
        <h2>Visualização</h2>
        <div class="preview">
          <p><strong>Número do BO:</strong> <span id="boDisplay">—</span></p>
          <p><strong>CPF do Cliente:</strong> <span id="cpfDisplay">—</span></p>
        </div>
      </div>

      <!-- Lado direito (formulário) -->
      <form action="createChamado.php" method="post" class="form-inputs">
        <label for="bo">Número de BO:</label>
        <input type="text" id="bo" name="bo" placeholder="Digite o número do BO" required>

        <label for="cliente">CPF do Cliente:</label>
        <input type="text" id="cliente" name="cliente" placeholder="Digite o CPF do cliente" required>

        <label for="cargo">Cargo:</label>
        <select name="cargo" id="cargo">
          <option value="">Selecione o cargo</option>
            $protect = true;
            if ($protect) require_once '../require_login.php';
            <?php

              include '../conexao.php';

              $result = select("Cargo");

              if (mysqli_num_rows($result) > 0) {
                          
                  while ($row = mysqli_fetch_assoc($result)) {
                      print_r("<option value='" . $row['codigo']."'>" . $row['nome']);
                  }

              }else {
                  print_r("sem cargos");//tem que virar excessão
              }

              ?>
        </select>

        <label for="conta">conta:</label>

        <?php
        $feedback = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          include '../conexao.php';
          if (!validaCampo('bo') || !validaCampo('cliente') || !validaCampo('cargo') || !validaCampo('conta')) {
            $feedback = '<div class="alert alert-danger mt-3"><i class="bi bi-exclamation-triangle"></i> Preencha todos os campos obrigatórios.</div>';
          } else {
            insert(['bo', 'cliente', 'cargo', 'conta'], $_POST, "Chamado");
            $feedback = '<div class="alert alert-success mt-3"><i class="bi bi-check-circle"></i> Chamado cadastrado com sucesso!</div>';
          }
        }

        ob_start();
        include '../conexao.php';
        $cargoOptions = '';
        $result = select("Cargo");
        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            $cargoOptions .= "<option value='" . $row['codigo'] . "'>" . htmlspecialchars($row['nome']) . "</option>";
          }
        } else {
          $cargoOptions = '<option value="">Nenhum cargo cadastrado</option>';
        }
        $contaOptions = '';
        $result = select("Conta_Sistema");
        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            $contaOptions .= "<option value='" . $row['codigo'] . "'>" . htmlspecialchars($row['nome']) . "</option>";
          }
        } else {
          $contaOptions = '<option value="">Nenhuma conta cadastrada</option>';
        }
        ob_end_clean();

        $content = '<div class="row justify-content-center">'
          .'<div class="col-12 col-lg-10">'
          .'<div class="card shadow-sm border-0">'
          .'<div class="card-body p-4">'
          .'<h2 class="mb-4 fw-bold text-center"><i class="bi bi-clipboard-plus text-primary"></i> Abrir Chamado</h2>'
          .'<div class="row">'
            .'<div class="col-md-5 mb-4 mb-md-0">'
              .'<div class="bg-light rounded p-3 h-100">'
                .'<h5 class="fw-semibold mb-3"><i class="bi bi-eye"></i> Visualização</h5>'
                .'<ul class="list-group">'
                  .'<li class="list-group-item"><strong>Número do BO:</strong> <span id="boDisplay">—</span></li>'
                  .'<li class="list-group-item"><strong>CPF do Cliente:</strong> <span id="cpfDisplay">—</span></li>'
                .'</ul>'
              .'</div>'
            .'</div>'
            .'<div class="col-md-7">'
              .'<form action="createChamado.php" method="post" id="chamadoForm">'
                .'<div class="mb-3">'
                  .'<label for="bo" class="form-label fw-semibold">Número de BO</label>'
                  .'<div class="input-group">'
                    .'<span class="input-group-text"><i class="bi bi-file-earmark-text"></i></span>'
                    .'<input type="text" class="form-control" id="bo" name="bo" placeholder="Digite o número do BO" required>'
                  .'</div>'
                .'</div>'
                .'<div class="mb-3">'
                  .'<label for="cliente" class="form-label fw-semibold">CPF do Cliente</label>'
                  .'<div class="input-group">'
                    .'<span class="input-group-text"><i class="bi bi-person"></i></span>'
                    .'<input type="text" class="form-control" id="cliente" name="cliente" placeholder="Digite o CPF do cliente" required>'
                  .'</div>'
                .'</div>'
                .'<div class="mb-3">'
                  .'<label for="cargo" class="form-label fw-semibold">Cargo</label>'
                  .'<div class="input-group">'
                    .'<span class="input-group-text"><i class="bi bi-briefcase"></i></span>'
                    .'<select class="form-select" name="cargo" id="cargo" required>'
                      .'<option value="">Selecione o cargo</option>'
                      .$cargoOptions
                    .'</select>'
                  .'</div>'
                .'</div>'
                .'<div class="mb-3">'
                  .'<label for="conta" class="form-label fw-semibold">Conta</label>'
                  .'<div class="input-group">'
                    .'<span class="input-group-text"><i class="bi bi-person-circle"></i></span>'
                    .'<select class="form-select" name="conta" id="conta" required>'
                      .'<option value="">Selecione a conta</option>'
                      .$contaOptions
                    .'</select>'
                  .'</div>'
                .'</div>'
                .'<button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> Abrir Chamado</button>'
              .'</form>'
              .$feedback
              .'<a href="../index.php" class="btn btn-link mt-3 w-100"><i class="bi bi-arrow-left"></i> Voltar para o início</a>'
            .'</div>'
          .'</div>'
          .'</div>'
          .'</div>'
          .'</div>';
        include '../template.php';
        ?>
        <script>
        // Preview dinâmico dos campos
        document.addEventListener('DOMContentLoaded', function() {
          const boInput = document.getElementById('bo');
          const cpfInput = document.getElementById('cliente');
          const boDisplay = document.getElementById('boDisplay');
          const cpfDisplay = document.getElementById('cpfDisplay');
          if (boInput && boDisplay) {
            boInput.addEventListener('input', function() {
              boDisplay.textContent = boInput.value || '—';
            });
          }
          if (cpfInput && cpfDisplay) {
            cpfInput.addEventListener('input', function() {
              cpfDisplay.textContent = cpfInput.value || '—';
            });
          }
        });
        </script>