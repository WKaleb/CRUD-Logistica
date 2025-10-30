<?php
    $id = 0;
    $cep = '';
    $logradouro = '';
    $numero = '';
    $bairro = '';
    $cidade = '';
    $estado = '';
    $tipo = 'Residencial'; // Valor padrão
    $titulo_form = 'Novo Endereço';
    $acao_form = 'cadastrar'; 

    $opcoes_tipo = ['Residencial', 'Comercial', 'Entrega', 'Cobrança'];
    $opcoes_estado = ['SP', 'RJ', 'MG', 'BA', 'PR', 'RS', 'SC', 'Outros']; // Lista de Estados mais comuns

    if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == 'editar') {
        
        $id = $_REQUEST['id'] ?? null;
        if (!$id) { /* tratamento de erro */ }
        
        $stmt = $conn->prepare("SELECT * FROM Endereco WHERE id = ? AND cliente_id = ?");
        $stmt->bind_param("ii", $id, $cliente_id);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if ($res->num_rows > 0) {
            $row = $res->fetch_object();
            
            $cep = $row->cep;
            $logradouro = $row->logradouro;
            $numero = $row->numero;
            $bairro = $row->bairro;
            $cidade = $row->cidade;
            $estado = $row->estado;
            $tipo = $row->tipo;

            $titulo_form = 'Editar Endereço ID: ' . $id;
            $acao_form = 'salvar-edicao';
        } else {
            print "<script>alert('Endereço não encontrado ou acesso negado.');</script>";
            header("Location: index.php?tabela=cliente&acao=editar&id={$cliente_id}"); 
            exit;
        }
        $stmt->close();
    }
?>

<h1><?php print $titulo_form; ?> para Cliente ID: <?php print $cliente_id; ?></h1>
<p><a href="index.php?tabela=cliente&acao=editar&id=<?php print $cliente_id; ?>" class="btn btn-secondary btn-sm">
    &lt; Voltar para Edição do Cliente
</a></p>

<form action="index.php?tabela=endereco&acao=<?php print $acao_form; ?>&cliente_id=<?php print $cliente_id; ?>" method="POST">
    
    <input type="hidden" value="<?php print $acao_form; ?>" name="acao"> 
    <input type="hidden" value="<?php print $cliente_id; ?>" name="cliente_id"> <?php if ($acao_form == 'salvar-edicao'): ?>
        <input type="hidden" value="<?php print $id; ?>" name="id">
    <?php endif; ?>

    <div class="mb-3">
        <label for="tipo">Tipo</label>
        <select class="form-control" name="tipo" id="tipo" required>
            <?php foreach ($opcoes_tipo as $op): ?>
                <option value="<?php print $op; ?>" <?php if ($op == $tipo) print 'selected'; ?>><?php print $op; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="mb-3">
        <label for="cep">CEP</label>
        <input type="text" class="form-control" name="cep" id="cep" value="<?php print $cep; ?>" required>
    </div>
    
    <div class="mb-3">
        <label for="logradouro">Logradouro</label>
        <input type="text" class="form-control" name="logradouro" id="logradouro" value="<?php print $logradouro; ?>" required>
    </div>
    
    <div class="mb-3 d-flex gap-3">
        <div class="w-25">
            <label for="numero">Número</label>
            <input type="text" class="form-control" name="numero" id="numero" value="<?php print $numero; ?>" required>
        </div>
        <div class="w-75">
            <label for="bairro">Bairro</label>
            <input type="text" class="form-control" name="bairro" id="bairro" value="<?php print $bairro; ?>" required>
        </div>
    </div>
    
    <div class="mb-3 d-flex gap-3">
        <div class="w-75">
            <label for="cidade">Cidade</label>
            <input type="text" class="form-control" name="cidade" id="cidade" value="<?php print $cidade; ?>" required>
        </div>
        <div class="w-25">
            <label for="estado">Estado</label>
            <select class="form-control" name="estado" id="estado" required>
                <?php foreach ($opcoes_estado as $op): ?>
                    <option value="<?php print $op; ?>" <?php if ($op == $estado) print 'selected'; ?>><?php print $op; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-primary">
            <?php print ($acao_form == 'cadastrar' ? 'Salvar Endereço' : 'Salvar Alterações'); ?>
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