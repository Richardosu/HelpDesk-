<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Cargo</title>
</head>
<body>


    <!-- Listagem dinâmica feita via JS -->

    <div id="lista-cliente"></div>
    <div id='edit-form'></div>
    
    <template id="template-cliente">
        <div class="cliente-card">
            <h3 class = "cliente-nome"></h3>
            <p class = "cliente-codigo"></p>
            <p class = "cliente-cpf"></p>
            <p class = "cliente-email"></p>
            <div class="actions">
                <button class="btn-editar">Editar</button>
                <button class="btn-excluir">Excluir</button>
            </div>
        </div>

    </template>

        
    <template id='edit-template'>
        <form action="">
            <label for="">nome: </label>
            <input type="text" id='cli-nome'>
            <label for="">email: </label>
            <input type="email" id='cli-email'>
            <label for="">cpf: </label>
            <input type="text" id='cli-cpf'>
            <div id="feedback-geral" role="status"></div>
            <button type="submit">Editar</button>
    
        </form>

    </template>

    <script type="module" src="mCliente.js"></script>

</body>
</html>