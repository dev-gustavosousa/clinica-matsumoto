<?php
switch($_REQUEST['acao']){

    case 'cadastrar':

        $id_funcionario = $_POST['id_funcionario'];
        $crm = $_POST['crm'];
        $esp = $_POST['id_especialidade'];

        $sql = "INSERT INTO medico (crm, id_funcionario, id_especialidade)
            VALUES ('{$crm}', '{$id_funcionario}', '{$esp}')";
        $res = $conn->query($sql);

        if($res == true){
            print "<script>alert('Médico cadastrado com sucesso!');</script>";
        } else {
            print "<script>alert('Erro ao cadastrar médico.');</script>";
        }

        print "<script>location.href='?page=listar-medico';</script>";
    break;

    case 'editar':

        $id_medico = $_POST['id_medico'];
        $id_funcionario  = $_POST['id_funcionario'];

        $nome   = $_POST['nome_funcionario'];
        $tel    = $_POST['telefone_funcionario'];
        $email  = $_POST['email_funcionario'];

        $crm = $_POST['crm'];
        $esp = $_POST['id_especialidade'];

        $sql1 = "UPDATE funcionario SET 
                    nome_funcionario='{$nome}',
                    telefone_funcionario='{$tel}',
                    email_funcionario='{$email}'
                 WHERE id_funcionario={$id_funcionario}";

        $res1 = $conn->query($sql1);

        $sql2 = "UPDATE medico SET 
                    crm='{$crm}',
                    id_especialidade='{$esp}'
                 WHERE id_medico={$id_medico}";

        $res2 = $conn->query($sql2);

        if($res1 && $res2){
            print "<script>alert('Médico editado com sucesso!');</script>";
        } else {
            print "<script>alert('Erro ao editar médico.');</script>";
        }

        print "<script>location.href='?page=listar-medico';</script>";
    break;

    case 'excluir':

        $sql = "DELETE FROM medico WHERE id_medico=".$_REQUEST['id_medico'];
        $res = $conn->query($sql);

        if($res){
            print "<script>alert('Médico excluído com sucesso!');</script>";
        } else {
            print "<script>alert('Erro ao excluir médico.');</script>";
        }

        print "<script>location.href='?page=listar-medico';</script>";
    break;
}
?>
