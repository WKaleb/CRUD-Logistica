<h1>Listagem de Remessas</h1>

<?php
    // Query com JOIN para pegar o nome do motorista
    $sql = "SELECT r.codigo_id, m.nome_motorista, r.descricao, r.peso, r.volume, r.status 
            FROM Remessa r
            LEFT JOIN Motorista m ON r.motorista_cpf = m.cpf
            ORDER BY r.codigo_id DESC"; 

    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0){
        print"<table class='table table-bordered table-striped'>
            <thead>
                <tr>
                    <th>Código (PK)</th>
                    <th>Motorista</th>
                    <th>Descrição</th>
                    <th>Peso (kg)</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>";

            while($row = $res->fetch_object()){
                print"<tr>
                    <td>".$row->codigo_id."</td>
                    <td>".($row->nome_motorista ?? 'N/A')."</td> <td>".$row->descricao."</td>
                    <td>".number_format($row->peso, 2, ',', '.')."</td>
                    <td>".$row->status."</td>
                    
                    <td>
                        <a href='index.php?tabela=remessa&acao=editar&codigo_id=".$row->codigo_id."' class='btn btn-success btn-sm'>Editar</a>

                        <form action='index.php?tabela=remessa&acao=excluir' method='POST' class='d-inline' 
                              onsubmit=\"return confirm('Tem certeza que deseja excluir a Remessa ".$row->codigo_id."?');\">
                            
                            <input type='hidden' name='acao' value='excluir'> 
                            <input type='hidden' name='codigo_id' value='".$row->codigo_id."'> 

                            <button type='submit' class='btn btn-danger btn-sm'>
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>";
            }
        print"</tbody>";
        print"</table>";
    }else{
        print"<p class='alert alert-info'>Nenhuma remessa cadastrada!</p>";
    }
?>