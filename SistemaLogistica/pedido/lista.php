<h1>Listagem de Pedidos</h1>

<?php
    // Query com JOIN para pegar o nome do cliente
    $sql = "SELECT p.id, c.nome AS nome_cliente, p.data_pedido, p.valor_total, p.status 
            FROM Pedido p 
            INNER JOIN Cliente c ON p.cliente_id = c.id
            ORDER BY p.data_pedido DESC"; 

    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0){
        print"<table class='table table-bordered table-striped'>
            <thead>
                <tr>
                    <th>ID Pedido</th>
                    <th>Cliente</th>
                    <th>Data</th>
                    <th>Valor Total</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>";

            while($row = $res->fetch_object()){
                print"<tr>
                    <td>".$row->id."</td>
                    <td>".$row->nome_cliente."</td> <td>".date('d/m/Y', strtotime($row->data_pedido))."</td>
                    <td>R$ ".number_format($row->valor_total, 2, ',', '.')."</td>
                    <td>".$row->status."</td>
                    
                    <td>
                        <a href='index.php?tabela=pedido&acao=editar&id=".$row->id."' class='btn btn-success btn-sm'>Editar</a>

                        <form action='index.php?tabela=pedido&acao=excluir' method='POST' class='d-inline' 
                              onsubmit=\"return confirm('Tem certeza que deseja excluir o Pedido ".$row->id."?');\">
                            
                            <input type='hidden' name='acao' value='excluir'> 
                            <input type='hidden' name='id' value='".$row->id."'> 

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
        print"<p class='alert alert-info'>Nenhum pedido cadastrado!</p>";
    }
?>