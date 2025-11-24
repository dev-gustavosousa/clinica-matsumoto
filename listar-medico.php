<h1>Listar Médicos</h1>

<?php
    $sql = "SELECT 
                m.id_medico,
                m.crm,
                f.nome_funcionario,
                e.nome_especialidade
            FROM medico m
            INNER JOIN funcionario f ON f.id_funcionario = m.id_funcionario
            INNER JOIN especialidade e ON e.id_especialidade = m.id_especialidade
            ORDER BY f.nome_funcionario";

    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0){
        print "<table class='table table-bordered table-striped'>";
        print "<tr>";
        print "<th>#</th>";
        print "<th>Nome</th>";
        print "<th>CRM</th>";
        print "<th>Especialidade</th>";
        print "<th>Ações</th>";
        print "</tr>";

        while($row = $res->fetch_object()){
            print "<tr>";
            print "<td>".$row->id_medico."</td>";
            print "<td>".$row->nome_funcionario."</td>";
            print "<td>".$row->crm."</td>";
            print "<td>".$row->nome_especialidade."</td>";

            print "<td>
                        <a href='?page=editar-medico&id_medico=".$row->id_medico."' class='btn btn-success'>Editar</a>

                        <a href='?page=salvar-medico&acao=excluir&id_medico=".$row->id_medico."' 
                           class='btn btn-danger'
                           onclick='return confirm(\"Tem certeza que deseja excluir?\");'>
                           Excluir
                        </a>
                   </td>";
            print "</tr>";
        }

        print "</table>";
    } else {
        print "<p>Nenhum médico encontrado.</p>";
    }
?>
