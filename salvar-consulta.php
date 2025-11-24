<?php
switch($_REQUEST['acao']){

    case 'cadastrar':

        $data      = $_POST['data_consulta'];
        $valor     = $_POST['valor_consulta'];
        $paciente  = $_POST['paciente_id_paciente'];
        $medico    = $_POST['medico_id_medico'];

        $sql = "INSERT INTO consulta
                (data_consulta, valor_consulta, paciente_id_paciente, medico_id_medico)
                VALUES ('{$data}', '{$valor}', '{$paciente}', '{$medico}')";

        $res = $conn->query($sql);

        if($res == true){
            print "<script>alert('Consulta cadastrada com sucesso!');</script>";
        } else {
            print "<script>alert('Erro ao cadastrar consulta.');</script>";
        }

        print "<script>location.href='?page=listar-consulta';</script>";
    break;

    case 'editar':

        $data      = $_POST['data_consulta'];
        $valor     = $_POST['valor_consulta'];
        $paciente  = $_POST['paciente_id_paciente'];
        $medico    = $_POST['medico_id_medico'];

        $sql = "UPDATE consulta SET
                    data_consulta='{$data}',
                    valor_consulta='{$valor}',
                    paciente_id_paciente='{$paciente}',
                    medico_id_medico='{$medico}'
                WHERE id_consulta=".$_REQUEST['id_consulta'];

        $res = $conn->query($sql);

        if($res == true){
            print "<script>alert('Consulta editada com sucesso!');</script>";
        } else {
            print "<script>alert('Erro ao editar consulta.');</script>";
        }

        print "<script>location.href='?page=listar-consulta';</script>";
    break;

    case 'excluir':

        $sql = "DELETE FROM consulta WHERE id_consulta=".$_REQUEST['id_consulta'];
        $res = $conn->query($sql);

        if($res == true){
            print "<script>alert('Consulta excluída com sucesso!');</script>";
        } else {
            print "<script>alert('Erro ao excluir consulta.');</script>";
        }

        print "<script>location.href='?page=listar-consulta';</script>";
    break;
}
?>
