$protect = true;
if ($protect) require_once '../../require_login.php';
<?php
$content = '<h2 class="mb-4 fw-bold"><i class="bi bi-list-task"></i> Chamados Recentes</h2>';
$content .= '<div class="row g-4">';
if (isset($chamados) && is_array($chamados) && count($chamados) > 0) {
    foreach ($chamados as $chamado) {
        $status = strtolower($chamado->status);
        $badge = $status === 'aberto' ? 'bg-danger' : ($status === 'em andamento' ? 'bg-warning text-dark' : 'bg-success');
        $content .= '<div class="col-12 col-md-6 col-lg-4">'
            .'<div class="card shadow-sm h-100">'
            .'<div class="card-body">'
            .'<h5 class="card-title">Chamado #'.htmlspecialchars($chamado->codigo).'</h5>'
            .'<h6 class="card-subtitle mb-2 text-muted"><i class="bi bi-person"></i> Cliente: '.htmlspecialchars($chamado->id_cliente).'</h6>'
            .'<span class="badge '.$badge.'">'.htmlspecialchars($chamado->status).'</span>'
            .'<ul class="list-unstyled mt-2 mb-2">'
                .'<li><i class="bi bi-file-earmark-text"></i> BO: '.htmlspecialchars($chamado->bo).'</li>'
                .'<li><i class="bi bi-person-badge"></i> Funcionário: '.htmlspecialchars($chamado->id_funcionario).'</li>'
                .'<li><i class="bi bi-calendar"></i> '.htmlspecialchars($chamado->data_abertura).'</li>'
            .'</ul>'
            .'<a href="#" class="btn btn-outline-primary w-100 mt-2"><i class="bi bi-eye"></i> Ver detalhes</a>'
            .'</div>'
            .'</div>'
            .'</div>';
    }
} else {
    $content .= '<div class="col-12"><div class="alert alert-info">Nenhum chamado encontrado.</div></div>';
}
$content .= '</div>';
include '../../template.php';
?>
