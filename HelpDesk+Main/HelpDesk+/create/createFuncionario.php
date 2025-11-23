
$protect = true;
if ($protect) require_once '../require_login.php';
<?php
$feedback = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  include '../conexao.php';
  if (!validaCampo('nome') || !validaCampo('cpf') || !validaCampo('email') || !validaCampo('cargo')) {
    $feedback = '<div class="alert alert-danger mt-3"><i class="bi bi-exclamation-triangle"></i> Preencha todos os campos obrigatórios.</div>';
  } else {
    insert(['nome','cpf','email','id_cargo'], $_POST, 'funcionario');
    $feedback = '<div class="alert alert-success mt-3"><i class="bi bi-check-circle"></i> Funcionário cadastrado com sucesso!</div>';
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
ob_end_clean();

$content = '<div class="row justify-content-center">'
  .'<div class="col-12 col-md-8 col-lg-6">'
  .'<div class="card shadow-sm border-0">'
  .'<div class="card-body p-4">'
  .'<h2 class="mb-4 fw-bold text-center"><i class="bi bi-person-badge-fill text-primary"></i> Cadastro de Funcionário</h2>'
  .'<form action="createFuncionario.php" method="post">'
    .'<div class="mb-3">'
      .'<label for="nome" class="form-label fw-semibold">Nome</label>'
      .'<div class="input-group">'
        .'<span class="input-group-text"><i class="bi bi-person"></i></span>'
        .'<input type="text" class="form-control" id="nome" name="nome" placeholder="Digite o nome completo" required>'
      .'</div>'
    .'</div>'
    .'<div class="mb-3">'
      .'<label for="cpf" class="form-label fw-semibold">CPF</label>'
      .'<div class="input-group">'
        .'<span class="input-group-text"><i class="bi bi-credit-card"></i></span>'
        .'<input type="text" class="form-control" id="cpf" name="cpf" placeholder="Digite o CPF" maxlength="11" required>'
      .'</div>'
    .'</div>'
    .'<div class="mb-3">'
      .'<label for="email" class="form-label fw-semibold">Email</label>'
      .'<div class="input-group">'
        .'<span class="input-group-text"><i class="bi bi-envelope"></i></span>'
        .'<input type="email" class="form-control" id="email" name="email" placeholder="Digite o email" required>'
      .'</div>'
    .'</div>'
    .'<div class="mb-3">'
      .'<label for="cargo" class="form-label fw-semibold">Cargo</label>'
      .'<div class="input-group">'
        .'<span class="input-group-text"><i class="bi bi-briefcase"></i></span>'
        .'<select class="form-select" id="cargo" name="cargo" required>'
          .'<option value="">Selecione o cargo</option>'
          .$cargoOptions
        .'</select>'
      .'</div>'
    .'</div>'
    .'<button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> Cadastrar Funcionário</button>'
  .'</form>'
  .$feedback
  .'<a href="../index.php" class="btn btn-link mt-3 w-100"><i class="bi bi-arrow-left"></i> Voltar para o início</a>'
  .'</div>'
  .'</div>'
  .'</div>'
  .'</div>';
include '../template.php';
?>

<?php

    if(!validaCampo('nome') && !validaCampo('email') && !validaCampo('cpf')){
        die('campos inválidos');
    }

    insert(['nome','cpf','email','id_cargo'], $_POST, 'funcionario');



?>
