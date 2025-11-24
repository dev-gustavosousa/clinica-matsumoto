<h1>Editar Consulta</h1>

<?php
$sql = "SELECT * FROM consulta WHERE id_consulta=".$_REQUEST['id_consulta'];
$res = $conn->query($sql);
$row = $res->fetch_object();
?>

<form action="?page=salvar-consulta" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id_consulta" value="<?php print $row->id_consulta; ?>">

    <div class="mb-3">
        <label>Data da Consulta:
            <input type="datetime-local" name="data_consulta" class="form-control"
                   value="<?php print date('Y-m-d\TH:i', strtotime($row->data_consulta)); ?>">
        </label>
    </div>

    <div class="mb-3">
        <label>Valor da Consulta:
            <input type="text" name="valor_consulta" class="form-control"
                   value="<?php print $row->valor_consulta; ?>">
        </label>
    </div>

    <div class="mb-3">
        <label>Paciente:
            <select name="paciente_id_paciente" class="form-control">

                <?php
                    $sql = "SELECT * FROM paciente ORDER BY nome_paciente";
                    $c = $conn->query($sql);

                    while($pac = $c->fetch_object()){
                        $selected = ($pac->id_paciente == $row->paciente_id_paciente) ? "selected" : "";
                        print "<option $selected value='{$pac->id_paciente}'>{$pac->nome_paciente}</option>";
                    }
                ?>

            </select>
        </label>
    </div>

    <div class="mb-3">
        <label>Médico:
            <select name="medico_id_medico" class="form-control">

                <?php
                    $sql = "SELECT 
                                m.id_medico,
                                f.nome_funcionario
                            FROM medico m
                            INNER JOIN funcionario f ON f.id_funcionario = m.id_funcionario
                            ORDER BY f.nome_funcionario";

                    $m = $conn->query($sql);

                    while($med = $m->fetch_object()){
                        $selected = ($med->id_medico == $row->medico_id_medico) ? "selected" : "";
                        print "<option $selected value='{$med->id_medico}'>{$med->nome_funcionario}</option>";
                    }
                ?>

            </select>
        </label>
    </div>

    <button type="submit" class="btn btn-primary">Salvar alterações</button>

</form>
