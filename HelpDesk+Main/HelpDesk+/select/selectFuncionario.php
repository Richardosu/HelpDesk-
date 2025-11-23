<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Cargo</title>
</head>
<body>


    <!-- Listagem dinâmica feita via JS -->

    <div id="lista-funcionario">

    </div>

    <div id='edit-form'></div>

    <div id='debug'>teste</div>

    <template id="template-funcionario">
        <div class="funcionario-card">
            <h3 class = "funcionario-nome"></h3>
            <p class = "funcionario-codigo"></p>
            <p class = "funcionario-cpf"></p>
            <p class = "funcionario-email"></p>
            <p class = "funcionario-cargo"></p>
            <p class = "funcionario-cargoID"></p>
            <div class="actions">
                <button class="btn-editar">Editar</button>
                <button class="btn-excluir">Excluir</button>
            </div>
        </div>
    </template>
    
    <template id='edit-template'>
        <form action="">
            <label for="">nome: </label>
            <input type="text" id='func-nome'>
            <label for="">email: </label>
            <input type="email" id='func-email'>
            <label for="">cpf: </label>
            <input type="text" id='func-cpf'>
            <label for="">id_cargo: </label>
            <input type="text" id='func-cargoID'>
            <div id="feedback-geral" role="status"></div>
            <button type="submit">Editar</button>
    
        </form>

    </template>
    
    <script type="module" src="mFuncionario.js"></script>

</body>
</html>