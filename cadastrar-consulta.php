<h1>Cadastrar Consulta</h1>

<form action="?page=salvar-consulta" method="POST">
    <input type="hidden" name="acao" value="cadastrar">

    <div class="mb-3">
        <label>Data da Consulta:
            <input type="datetime-local" name="data_consulta" class="form-control" required>
        </label>
    </div>

    <div class="mb-3">
        <label>Valor da Consulta:
            <input type="text" name="valor_consulta" class="form-control">
        </label>
    </div>

    <div class="mb-3">
        <label>Paciente:
            <select name="paciente_id_paciente" class="form-control" required>

                <?php
                    $sql = "SELECT * FROM paciente ORDER BY nome_paciente";
                    $res = $conn->query($sql);

                    while($pac = $res->fetch_object()){
                        print "<option value='{$pac->id_paciente}'>{$pac->nome_paciente}</option>";
                    }
                ?>

            </select>
        </label>
    </div>

    <div class="mb-3">
        <label>Médico:
            <select name="medico_id_medico" class="form-control" required>

                <?php
                    $sql = "SELECT 
                                m.id_medico,
                                f.nome_funcionario
                            FROM medico m
                            INNER JOIN funcionario f ON f.id_funcionario = m.id_funcionario
                            ORDER BY f.nome_funcionario";

                    $res = $conn->query($sql);

                    while($med = $res->fetch_object()){
                        print "<option value='{$med->id_medico}'>{$med->nome_funcionario}</option>";
                    }
                ?>

            </select>
        </label>
    </div>

    <button type="submit" class="btn btn-primary">Salvar</button>

</form>
