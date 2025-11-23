<?php
require_once __DIR__ . '/../conexao.php';
require_once __DIR__ . '/../models/Chamado.php';

class ChamadoController {
    public static function listar() {
        $result = select('Chamado');
        $chamados = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $chamados[] = new Chamado($row);
        }
        include __DIR__ . '/../views/chamado/listar.php';
    }
}
