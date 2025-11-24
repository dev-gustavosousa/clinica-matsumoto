<h1>Editar Médico</h1>

<?php
$sql = "SELECT * FROM medico WHERE id_medico=" . $_REQUEST['id_medico'];
$res = $conn->query($sql);
$med = $res->fetch_object();

$sql2 = "SELECT * FROM funcionario WHERE id_funcionario=" . $med->id_funcionario;
$res2 = $conn->query($sql2);
$fun = $res2->fetch_object();
?>

<form action="?page=salvar-medico" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id_medico" value="<?php echo $med->id_medico; ?>">
    <input type="hidden" name="id_funcionario" value="<?php echo $fun->id_funcionario; ?>">

    <div class="mb-3">
        <label class="form-label">Nome do Médico
        <input type="text" name="nome_funcionario" class="form-control"
               value="<?php echo $fun->nome_funcionario; ?>" required>
        </label>
    </div>

    <div class="mb-3">
        <label class="form-label">Telefone
            <input type="text" name="telefone_funcionario" class="form-control"
               value="<?php echo $fun->telefone_funcionario; ?>">
        </label>
    </div>

    <div class="mb-3">
        <label class="form-label">E-mail:
            <input type="email" name="email_funcionario" class="form-control"
               value="<?php echo $fun->email_funcionario; ?>">
        </label>
    </div>

    <div class="mb-3">
        <label class="form-label">CRM
            <input type="text" name="crm" class="form-control"
               value="<?php echo $med->crm; ?>" required>
        </label>
    </div>

    <div class="mb-3">
        <label class="form-label">Especialidade
            <select name="id_especialidade" class="form-control" required>
        </label>
            <?php
                $sql = "SELECT * FROM especialidade ORDER BY nome_especialidade";
                $result = $conn->query($sql);

                while ($esp = $result->fetch_object()) {
                    $selected = ($esp->id_especialidade == $med->id_especialidade) ? "selected" : "";
                    echo "<option value='{$esp->id_especialidade}' $selected>{$esp->nome_especialidade}</option>";
                }
            ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
</form>
