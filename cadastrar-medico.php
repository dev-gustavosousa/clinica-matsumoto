<h1>Cadastrar Médico</h1>

<form action="?page=salvar-medico" method="POST">
    <input type="hidden" name="acao" value="cadastrar">

    <div class="mb-3">
        <label>Selecione o Funcionário:
            <select name="id_funcionario" class="form-control" required>
                <option value="">-- Selecione --</option>

                <?php
                    $sql = "SELECT * FROM funcionario ORDER BY nome_funcionario";
                    $res = $conn->query($sql);

                    while($fun = $res->fetch_object()){
                        print "<option value='{$fun->id_funcionario}'>
                                {$fun->nome_funcionario}
                               </option>";
                    }
                ?>
            </select>
        </label>
    </div>

    <div class="mb-3">
        <label>CRM:
            <input type="text" name="crm" class="form-control" required>
        </label>
    </div>

    <div class="mb-3">
        <label>Especialidade:
            <select name="id_especialidade" class="form-control" required>

                <?php
                    $sql = "SELECT * FROM especialidade ORDER BY nome_especialidade";
                    $res = $conn->query($sql);

                    while($esp = $res->fetch_object()){
                        print "<option value='{$esp->id_especialidade}'>
                                {$esp->nome_especialidade}
                               </option>";
                    }
                ?>

            </select>
        </label>
    </div>

    <button type="submit" class="btn btn-primary">Cadastrar Médico</button>

</form>
