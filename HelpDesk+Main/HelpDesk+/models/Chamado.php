<?php
class Chamado {
    public $codigo;
    public $bo;
    public $status;
    public $id_cliente;
    public $id_funcionario;
    public $id_conta;
    public $id_cargo;
    public $data_abertura;
    public $data_fechamento;

    public function __construct($dados) {
        foreach ($dados as $key => $value) {
            $this->$key = $value;
        }
    }
}
