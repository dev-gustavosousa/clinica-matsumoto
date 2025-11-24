<h1>Listar Consultas</h1>

<?php
    $sql = "SELECT 
                c.id_consulta,
                c.data_consulta,
                c.valor_consulta,
                p.nome_paciente,
                f.nome_funcionario AS nome_medico
            FROM consulta c
            INNER JOIN paciente p ON p.id_paciente = c.paciente_id_paciente
            INNER JOIN medico m ON m.id_medico = c.medico_id_medico
            INNER JOIN funcionario f ON f.id_funcionario = m.id_funcionario
            ORDER BY c.data_consulta DESC";

    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0){
        print "<table class='table table-bordered table-striped'>";
        print "<tr>";
        print "<th>Data</th>";
        print "<th>Valor</th>";
        print "<th>Paciente</th>";
        print "<th>Médico</th>";
        print "<th>Ações</th>";
        print "</tr>";

        while($row = $res->fetch_object()){

            print "<tr>";
            print "<td>".$row->data_consulta."</td>";
            print "<td>".$row->valor_consulta."</td>";
            print "<td>".$row->nome_paciente."</td>";
            print "<td>".$row->nome_medico."</td>";

            print "<td>
                        <a href='?page=editar-consulta&id_consulta=".$row->id_consulta."' class='btn btn-success'>
                            Editar
                        </a>

                        <a href='?page=salvar-consulta&acao=excluir&id_consulta=".$row->id_consulta."'
                           class='btn btn-danger'
                           onclick='return confirm(\"Tem certeza que deseja excluir?\");'>
                            Excluir
                        </a>
                   </td>";

            print "</tr>";
        }

        print "</table>";
    } else {
        print "<p>Nenhuma consulta encontrada.</p>";
    }
?>
