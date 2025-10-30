<h1>Listagem de Motoristas</h1>

<?php
    $sql = "SELECT cpf, nome_motorista, cnh_motorista FROM Motorista"; 
    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0){
        print"<table class='table table-bordered table-striped'>
            <thead>
                <tr>
                    <th>CPF (PK)</th>
                    <th>Nome</th>
                    <th>CNH</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>";

            while($row = $res->fetch_object()){
                print"<tr>
                    <td>".$row->cpf."</td>
                    <td>".$row->nome_motorista."</td>
                    <td>".$row->cnh_motorista."</td>
                    
                    <td>
                        <a href='index.php?tabela=motorista&acao=editar&cpf=".$row->cpf."' class='btn btn-success btn-sm'>Editar</a>

                        <form action='index.php?tabela=motorista&acao=excluir' method='POST' class='d-inline' 
                              onsubmit=\"return confirm('Tem certeza que deseja excluir o motorista (".$row->nome_motorista.")? ATENÇÃO: Se houver remessas vinculadas, a exclusão irá FALHAR.');\">
                            
                            <input type='hidden' name='acao' value='excluir'> 
                            <input type='hidden' name='cpf' value='".$row->cpf."'> 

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
        print"<p class='alert alert-info'>Nenhum motorista cadastrado!</p>";
    }
?>