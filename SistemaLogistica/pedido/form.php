
<?php
    $id = 0;
    $cliente_id = '';
    $data_pedido = date('Y-m-d'); // Data atual como padrão
    $valor_total = '0.00';
    $status = 'Pendente';
    $titulo_form = 'Novo Pedido';
    $acao_form = 'cadastrar'; 
    $opcoes_status = ['Pendente', 'Processado', 'Enviado', 'Entregue', 'Cancelado'];

    if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == 'editar') {        
        $id = $_REQUEST['id'];
        $stmt = $conn->prepare("SELECT id, cliente_id, data_pedido, valor_total, status FROM Pedido WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if ($res->num_rows > 0) {
            $row = $res->fetch_object();
            
            $cliente_id = $row->cliente_id;
            $data_pedido = $row->data_pedido;
            $valor_total = $row->valor_total;
            $status = $row->status;

            $titulo_form = 'Editar Pedido ID: ' . $id;
            $acao_form = 'salvar-edicao';
        } else {
            print "<p class='alert alert-danger'>Pedido não encontrado.</p>";
            print "<script>location.href='index.php?tabela=pedido&acao=listar';</script>"; 
            exit;
        }
        $stmt->close();
    }
    
    $clientes_res = $conn->query("SELECT id, nome FROM Cliente ORDER BY nome ASC");
?>

<h1><?php print $titulo_form; ?></h1>

<form action="index.php?tabela=pedido&acao=<?php print $acao_form; ?>" method="POST">
    
    <input type="hidden" value="<?php print $acao_form; ?>" name="acao"> 

    <?php if ($acao_form == 'salvar-edicao'): ?>
        <input type="hidden" value="<?php print $id; ?>" name="id">
    <?php endif; ?>

    <div class="mb-3">
        <label for="cliente_id">Cliente</label>
        <select class="form-control" name="cliente_id" id="cliente_id" required>
            <option value="">Selecione um Cliente</option>
            
            <?php while($cliente = $clientes_res->fetch_object()): ?>
                <option value="<?php print $cliente->id; ?>"
                    <?php if ($cliente->id == $cliente_id) print 'selected'; ?>>
                    <?php print $cliente->nome; ?>
                </option>
            <?php endwhile; ?>
            
        </select>
    </div>
    
    <div class="mb-3">
        <label for="data_pedido">Data do Pedido</label>
        <input type="date" class="form-control" name="data_pedido" id="data_pedido"
        value="<?php print $data_pedido; ?>" required>
    </div>
    
    <div class="mb-3">
        <label for="valor_total">Valor Total (R$)</label>
        <input type="number" step="0.01" class="form-control" name="valor_total" id="valor_total"
        value="<?php print number_format((float)$valor_total, 2, '.', ''); ?>" required>
    </div>
    
    <div class="mb-3">
        <label for="status">Status</label>
        <select class="form-control" name="status" id="status" required>
            <?php foreach ($opcoes_status as $op): ?>
                <option value="<?php print $op; ?>"
                    <?php if ($op == $status) print 'selected'; ?>>
                    <?php print $op; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-primary">
            <?php print ($acao_form == 'cadastrar' ? 'Cadastrar Pedido' : 'Salvar Alterações'); ?>
        </button>
    </div>
</form>
<?php if ($acao_form == 'salvar-edicao'): ?>
    <h2>Itens do Pedido (A Implementar)</h2>
    <?php endif; ?>