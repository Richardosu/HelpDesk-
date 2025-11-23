<?php
/**
 * Script de Configuração do Administrador
 * Cria automaticamente um cargo Administrador, funcionário e conta de admin
 * 
 * Acesse este arquivo uma vez para criar o admin padrão
 * Depois pode deletar este arquivo por segurança
 */

require_once 'conexao.php';

$mensagem = '';
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['criar_admin'])) {
    try {
        // 1. Criar cargo "Administrador" se não existir
        $cargoResult = selectWhere('Cargo', ['codigo'], "LOWER(nome) = 'administrador'");
        
        if (!$cargoResult || mysqli_num_rows($cargoResult) === 0) {
            $cargoAdmin = insert(['nome'], ['nome' => 'Administrador'], 'Cargo');
            if ($cargoAdmin) {
                $cargoResult = selectWhere('Cargo', ['codigo'], "LOWER(nome) = 'administrador'");
            }
        }
        
        if ($cargoResult && mysqli_num_rows($cargoResult) > 0) {
            $cargo = mysqli_fetch_assoc($cargoResult);
            $cargoId = $cargo['codigo'];
            
            // 2. Verificar se já existe funcionário admin
            $funcAdmin = selectWhere('Funcionario', ['codigo'], "LOWER(email) = 'admin@helpdesk.com'");
            
            $funcionarioId = null;
            
            if ($funcAdmin && mysqli_num_rows($funcAdmin) > 0) {
                $func = mysqli_fetch_assoc($funcAdmin);
                $funcionarioId = $func['codigo'];
                $mensagem .= 'Funcionário administrador já existe. ';
            } else {
                // Criar funcionário administrador
                $dadosFunc = [
                    'nome' => 'Administrador',
                    'cpf' => '00000000000',
                    'email' => 'admin@helpdesk.com',
                    'id_cargo' => $cargoId
                ];
                
                $funcCriado = insert(['nome', 'cpf', 'email', 'id_cargo'], $dadosFunc, 'Funcionario');
                
                if ($funcCriado) {
                    $funcResult = selectWhere('Funcionario', ['codigo'], "email = 'admin@helpdesk.com'");
                    if ($funcResult && mysqli_num_rows($funcResult) > 0) {
                        $func = mysqli_fetch_assoc($funcResult);
                        $funcionarioId = $func['codigo'];
                        $mensagem .= 'Funcionário administrador criado. ';
                    }
                }
            }
            
            // 3. Criar conta com username "admin"
            if ($funcionarioId) {
                // Verificar se já existe conta
                $contaExist = selectWhere('Conta_Sistema', ['codigo'], "Id_funcionario = $funcionarioId");
                
                if ($contaExist && mysqli_num_rows($contaExist) > 0) {
                    // Atualizar senha
                    $senhaHash = password_hash('0000', PASSWORD_DEFAULT);
                    $conta = mysqli_fetch_assoc($contaExist);
                    update('Conta_Sistema', ['senha' => $senhaHash], "codigo = " . $conta['codigo']);
                    $mensagem .= 'Conta atualizada com senha padrão. ';
                } else {
                    // Criar nova conta
                    $senhaHash = password_hash('0000', PASSWORD_DEFAULT);
                    $dadosConta = [
                        'senha' => $senhaHash,
                        'Id_funcionario' => $funcionarioId
                    ];
                    
                    $contaCriada = insert(['senha', 'Id_funcionario'], $dadosConta, 'Conta_Sistema');
                    
                    if ($contaCriada) {
                        $mensagem .= 'Conta de administrador criada. ';
                    }
                }
                
                $sucesso = true;
                $mensagem = '<div class="alert alert-success"><i class="bi bi-check-circle"></i> <strong>Sucesso!</strong> ' . $mensagem . 'Login: <strong>admin</strong> (ID: ' . $funcionarioId . ') | Senha: <strong>0000</strong></div>';
            }
        }
    } catch (Exception $e) {
        $mensagem = '<div class="alert alert-danger"><i class="bi bi-x-circle"></i> Erro: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}

// Buscar informações atuais
$adminInfo = null;
$funcAdmin = selectWhere('Funcionario', ['codigo', 'nome', 'email'], "LOWER(email) = 'admin@helpdesk.com'");
if ($funcAdmin && mysqli_num_rows($funcAdmin) > 0) {
    $adminInfo = mysqli_fetch_assoc($funcAdmin);
    $contaAdmin = selectWhere('Conta_Sistema', ['codigo'], "Id_funcionario = " . $adminInfo['codigo']);
    $adminInfo['tem_conta'] = ($contaAdmin && mysqli_num_rows($contaAdmin) > 0);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurar Administrador - HelpDesk+</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/animations.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box scale-in" style="max-width: 600px;">
            <div class="login-logo">
                <h1>
                    <i class="bi bi-gear"></i>
                    Configurar Admin
                </h1>
                <p>HelpDesk+</p>
            </div>
            
            <?php if ($mensagem): ?>
                <?php echo $mensagem; ?>
            <?php endif; ?>
            
            <?php if ($adminInfo): ?>
                <div class="card-modern mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            <i class="bi bi-info-circle text-primary"></i>
                            Status do Administrador
                        </h5>
                        <div class="mb-2">
                            <strong>ID do Funcionário:</strong> #<?php echo $adminInfo['codigo']; ?>
                        </div>
                        <div class="mb-2">
                            <strong>Nome:</strong> <?php echo htmlspecialchars($adminInfo['nome']); ?>
                        </div>
                        <div class="mb-2">
                            <strong>Email:</strong> <?php echo htmlspecialchars($adminInfo['email']); ?>
                        </div>
                        <div class="mb-2">
                            <strong>Conta:</strong> 
                            <?php if ($adminInfo['tem_conta']): ?>
                                <span class="badge bg-success">Criada</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Não criada</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="card-modern mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-shield-check text-primary"></i>
                        Credenciais do Administrador
                    </h5>
                    <div class="alert alert-info">
                        <strong>Username:</strong> admin<br>
                        <strong>Senha:</strong> 0000<br>
                        <small class="text-muted">Use o ID do funcionário (#<?php echo $adminInfo['codigo'] ?? '?'; ?>) ou "admin" como usuário</small>
                    </div>
                </div>
            </div>
            
            <form method="post">
                <button type="submit" name="criar_admin" class="btn-modern btn-modern-primary w-100">
                    <i class="bi bi-gear"></i>
                    Criar/Atualizar Administrador
                </button>
            </form>
            
            <div class="text-center mt-4">
                <a href="admin_login.php" class="text-muted" style="text-decoration: none; font-size: 0.9rem;">
                    <i class="bi bi-arrow-left"></i> Ir para login administrativo
                </a>
            </div>
            
            <div class="alert alert-warning mt-4" style="font-size: 0.85rem;">
                <i class="bi bi-exclamation-triangle"></i>
                <strong>Segurança:</strong> Após configurar, considere deletar este arquivo (setup_admin.php) por segurança.
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

