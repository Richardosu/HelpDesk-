<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Cargo</title>
</head>
<body>


    <!-- Listagem dinâmica feita via JS -->

    <div id="lista-conta"></div>
    <div id='edit-form'></div>

    <template id="template-conta">
        <div class="card-conta">

            <h3 class='conta-codigo'></h3>
            <p class='conta-email'></p>
            <p class='conta-senha'></p>
            <p class='conta-nome'></p>
            <p class='conta-cpf'></p>
            <p class='conta-idF'></p>
            <div class="actions">
                <button class="btn-editar">Editar</button>
                <button class="btn-excluir">Excluir</button>
            </div>
        </div>
    </template>

        
    <template id='edit-template'>
        <form action="">
            <label for="">senha: </label>
            <input type="text" id='conta-senha'>
            <label for="">funcionario id: </label>
            <input type="text" id='conta-funcId'>
            <div id="feedback-geral" role="status"></div>
            <button type="submit">Editar</button>
        </form>

    </template>
    
    <script type="module" src="mConta.js"></script>

</body>
</html>
