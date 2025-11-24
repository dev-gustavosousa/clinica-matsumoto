<h1>Cadastrar Especialidade</h1>
<form action="?page=salvar-especialidade" method="POST">
    <input type="hidden" name="acao" value="cadastrar">
    <div class="mb-3">
        <label>Tipo
            <input type="text" name="nome_especialidade" class="form-control">
        </label>
    </div>
    <div>
        <button type="submit" class="btn btn-primary">Enviar</button>
    </div> 
</form>