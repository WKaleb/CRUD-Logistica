<?php
    $id = 0;
    $nome = '';
    $cpf = '';
    $cnpj = '';
    $email = '';
    $telefone = '';
    $titulo_form = 'Novo Cliente';
    $acao_form = 'cadastrar';

    if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == 'editar') {
        
        if (!isset($_REQUEST['id'])) {
            print "<p class='alert alert-danger'>ID do Cliente não fornecido para edição.</p>";
            print "<script>location.href='index.php?tabela=cliente&acao=listar';</script>"; 
            exit;
        }
        
        $id = $_REQUEST['id'];
        $stmt = $conn->prepare("SELECT id, nome, cpf, cnpj, email, telefone FROM cliente WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        $res = $stmt->get_result();
        
        if ($res->num_rows > 0) {
            $row = $res->fetch_object();
            $nome = $row->nome;
            $cpf = $row->cpf;
            $cnpj = $row->cnpj;
            $email = $row->email;
            $telefone = $row->telefone;

            $titulo_form = 'Editar Cliente ID: ' . $id;
            $acao_form = 'salvar-edicao';
            
        } else {
            print "<p class='alert alert-danger'>Cliente não encontrado.</p>";
            print "<script>location.href='index.php?tabela=cliente&acao=listar';</script>"; 
            exit;
        }
        $stmt->close();
    }
?>

<h1><?php print $titulo_form; ?></h1>

<form action="index.php?tabela=cliente&acao=<?php print $acao_form; ?>" method="POST">
    
    <input type="hidden" value="<?php print $acao_form; ?>" name="acao"> 

    <?php if ($acao_form == 'salvar-edicao'): ?>
        <input type="hidden" value="<?php print $id; ?>" name="id">
    <?php endif; ?>

    <div class="mb-3">
        <label for="nome">Nome / Razão Social</label>
        <input type="text" class="form-control" name="nome" id="nome"
        value="<?php print $nome; ?>" required>
    </div>
    
    <div class="mb-3">
        <label for="cpf">CPF</label>
        <input type="text" class="form-control" name="cpf" id="cpf"
        value="<?php print $cpf; ?>">
    </div>
    
    <div class="mb-3">
        <label for="cnpj">CNPJ</label>
        <input type="text" class="form-control" name="cnpj" id="cnpj"
        value="<?php print $cnpj; ?>">
    </div>

    <div class="mb-3">
        <label for="email">Email</label>
        <input type="email" class="form-control" name="email" id="email"
        value="<?php print $email; ?>">
    </div>

    <div class="mb-3">
        <label for="telefone">Telefone</label>
        <input type="text" class="form-control" name="telefone" id="telefone"
        value="<?php print $telefone; ?>">
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-primary">
            <?php print ($acao_form == 'cadastrar' ? 'Cadastrar Cliente' : 'Salvar Alterações'); ?>
        </button>
    </div>
</form>
<?php if ($acao_form == 'salvar-edicao'): ?>
    
    <hr class="my-5">
    <h2>Gerenciar Endereços</h2>
    
    <a href="index.php?tabela=endereco&acao=novo&cliente_id=<?php print $id; ?>" class="btn btn-success mb-3">
        + Adicionar Novo Endereço
    </a>
    
    <?php
        // ⚠️ ATENÇÃO: Verifique se a variável $id do cliente está definida aqui.
        // Pelo seu código, ela está definida no bloco PHP inicial, o que é ótimo!
        
        $sql_end = "SELECT id, tipo, logradouro, numero, cidade, estado FROM Endereco WHERE cliente_id = {$id}";
        $res_end = $conn->query($sql_end);
        
        if ($res_end && $res_end->num_rows > 0) {
            print"<table class='table table-bordered table-striped'>
                <thead>
                    <tr>
                        <th>Tipo</th>
                        <th>Logradouro</th>
                        <th>Número</th>
                        <th>Cidade/Estado</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>";

                while($row_end = $res_end->fetch_object()){
                    print"<tr>
                        <td>".$row_end->tipo."</td>
                        <td>".$row_end->logradouro."</td>
                        <td>".$row_end->numero."</td>
                        <td>".$row_end->cidade." / ".$row_end->estado."</td>
                        <td>
                            <a href='index.php?tabela=endereco&acao=editar&cliente_id={$id}&id=".$row_end->id."' class='btn btn-sm btn-success'>Editar</a>

                            <form action='index.php?tabela=endereco&acao=excluir&cliente_id={$id}' method='POST' class='d-inline' 
                                  onsubmit=\"return confirm('Tem certeza que deseja excluir este endereço (".$row_end->logradouro.")?');\">
                                
                                <input type='hidden' name='acao' value='excluir'> 
                                <input type='hidden' name='id' value='".$row_end->id."'> 

                                <button type='submit' class='btn btn-sm btn-danger'>
                                    Excluir
                                </button>
                            </form>
                        </td>
                    </tr>";
                }
            print"</tbody></table>";
        } else {
            print"<p class='alert alert-info'>Nenhum endereço cadastrado para este cliente.</p>";
        }
    ?>

<?php endif; ?>