<h1>Listagem de Clientes</h1>

<?php
    $sql = "SELECT id, nome, cpf, cnpj, email, telefone FROM Cliente"; 

    $res = $conn->query($sql);

    $qtd = $res->num_rows;

    if($qtd > 0){
        print"<table class='table table-bordered table-striped'>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome/Razão Social</th>
                    <th>CPF</th>
                    <th>CNPJ</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>";

            while($row = $res->fetch_object()){
                print"<tr>
                    <td>".$row->id."</td>
                    
                    <td>".$row->nome."</td>
                    <td>".$row->cpf."</td>
                    <td>".$row->cnpj."</td>
                    <td>".$row->email."</td>
                    <td>".$row->telefone."</td>
                    
                    <td>
                        <a href='index.php?tabela=cliente&acao=editar&id=".$row->id."' class='btn btn-success btn-sm'>Editar</a>

                        <form action='index.php?tabela=cliente&acao=excluir' method='POST' class='d-inline' 
                              onsubmit=\"return confirm('Tem certeza que deseja excluir o cliente (".$row->nome.")? ATENÇÃO: Se houver pedidos ou endereços vinculados, a exclusão irá FALHAR.');\">
                            
                            <input type='hidden' name='acao' value='excluir'> 
                            <input type='hidden' name='id' value='".$row->id."'> 

                            <button type='submit' name='delete-cliente' class='btn btn-danger btn-sm'>
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>";
            }
        print"</tbody>";
        print"</table>";
    }else{
        print"<p class='alert alert-info'>Nenhum cliente cadastrado!</p>";
    }
?>