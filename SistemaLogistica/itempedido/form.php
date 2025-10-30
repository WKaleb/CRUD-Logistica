<?php
    $id = 0;
    // O $pedido_id já está definido no controller e disponível aqui
    $nome_item = '';
    $quantidade = 1;
    $valor_unitario = '0.00';
    $titulo_form = 'Novo Item do Pedido';
    $acao_form = 'cadastrar'; 

    if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == 'editar') {
        
        $id = $_REQUEST['id'] ?? null;
        if (!$id) { /* tratamento de erro */ }
        
        $stmt = $conn->prepare("SELECT * FROM ItemPedido WHERE id = ? AND pedido_id = ?");
        $stmt->bind_param("ii", $id, $pedido_id);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if ($res->num_rows > 0) {
            $row = $res->fetch_object();
            
            $nome_item = $row->nome_item;
            $quantidade = $row->quantidade;
            $valor_unitario = $row->valor_unitario;

            $titulo_form = 'Editar Item ID: ' . $id;
            $acao_form = 'salvar-edicao';
        } else {
            print "<script>alert('Item não encontrado ou acesso negado.');</script>";
            header("Location: index.php?tabela=pedido&acao=editar&id={$pedido_id}"); 
            exit;
        }
        $stmt->close();
    }
?>

<h1><?php print $titulo_form; ?> para Pedido ID: <?php print $pedido_id; ?></h1>
<p><a href="index.php?tabela=pedido&acao=editar&id=<?php print $pedido_id; ?>" class="btn btn-secondary btn-sm">
    &lt; Voltar para Edição do Pedido
</a></p>

<form action="index.php?tabela=itempedido&acao=<?php print $acao_form; ?>&pedido_id=<?php print $pedido_id; ?>" method="POST">
    
    <input type="hidden" value="<?php print $acao_form; ?>" name="acao"> 
    <input type="hidden" value="<?php print $pedido_id; ?>" name="pedido_id"> <?php if ($acao_form == 'salvar-edicao'): ?>
        <input type="hidden" value="<?php print $id; ?>" name="id">
    <?php endif; ?>

    <div class="mb-3">
        <label for="nome_item">Nome/Descrição do Item</label>
        <input type="text" class="form-control" name="nome_item" id="nome_item" value="<?php print $nome_item; ?>" required>
    </div>
    
    <div class="mb-3 d-flex gap-3">
        <div class="w-50">
            <label for="quantidade">Quantidade</label>
            <input type="number" class="form-control" name="quantidade" id="quantidade" min="1"
            value="<?php print $quantidade; ?>" required>
        </div>
        <div class="w-50">
            <label for="valor_unitario">Valor Unitário (R$)</label>
            <input type="number" step="0.01" class="form-control" name="valor_unitario" id="valor_unitario"
            value="<?php print number_format((float)$valor_unitario, 2, '.', ''); ?>" required>
        </div>
    </div>
    
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">
            <?php print ($acao_form == 'cadastrar' ? 'Salvar Item' : 'Salvar Alterações'); ?>
        </button>
    </div>
</form>
<?php if ($acao_form == 'salvar-edicao'): ?>
    
    <hr class="my-5">
    <h2>Gerenciar Itens do Pedido</h2>
    
    <a href="index.php?tabela=itempedido&acao=novo&pedido_id=<?php print $id; ?>" class="btn btn-success mb-3">
        + Adicionar Novo Item
    </a>
    
    <?php
        $sql_item = "SELECT id, nome_item, quantidade, valor_unitario FROM ItemPedido WHERE pedido_id = {$id}";
        $res_item = $conn->query($sql_item);
        
        if ($res_item && $res_item->num_rows > 0) {
            $total_pedido = 0; // Variável para calcular o total
            
            print"<table class='table table-bordered table-striped'>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item</th>
                        <th>Quantidade</th>
                        <th>Valor Unitário</th>
                        <th>Subtotal</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>";

                while($row_item = $res_item->fetch_object()){
                    $subtotal = $row_item->quantidade * $row_item->valor_unitario;
                    $total_pedido += $subtotal;
                    
                    print"<tr>
                        <td>".$row_item->id."</td>
                        <td>".$row_item->nome_item."</td>
                        <td>".$row_item->quantidade."</td>
                        <td>R$ ".number_format($row_item->valor_unitario, 2, ',', '.')."</td>
                        <td>R$ ".number_format($subtotal, 2, ',', '.')."</td>
                        <td>
                            <a href='index.php?tabela=itempedido&acao=editar&pedido_id={$id}&id=".$row_item->id."' class='btn btn-sm btn-success'>Editar</a>

                            <form action='index.php?tabela=itempedido&acao=excluir&pedido_id={$id}' method='POST' class='d-inline' 
                                  onsubmit=\"return confirm('Tem certeza que deseja excluir o item: ".$row_item->nome_item."?');\">
                                
                                <input type='hidden' name='acao' value='excluir'> 
                                <input type='hidden' name='id' value='".$row_item->id."'> 

                                <button type='submit' class='btn btn-sm btn-danger'>
                                    Excluir
                                </button>
                            </form>
                        </td>
                    </tr>";
                }
            print"</tbody>";
            
            // Rodapé com o Total do Pedido
            print"<tfoot>
                <tr class='table-primary'>
                    <th colspan='4' class='text-end'>TOTAL DO PEDIDO:</th>
                    <th>R$ ".number_format($total_pedido, 2, ',', '.')."</th>
                    <th></th>
                </tr>
            </tfoot>";
            
            print"</table>";
            
        } else {
            print"<p class='alert alert-info'>Nenhum item cadastrado para este pedido.</p>";
        }
    ?>

<?php endif; ?>