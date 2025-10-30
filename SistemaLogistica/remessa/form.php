<?php
    $codigo_id = '';
    $codigo_id_original = '';
    $motorista_cpf = '';
    $descricao = '';
    $peso = '0.00';
    $volume = '0.00';
    $status = 'Em trânsito';
    $titulo_form = 'Nova Remessa';
    $acao_form = 'cadastrar'; 

    $opcoes_status = ['Em trânsito', 'Entregue', 'Atrasada'];

    if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == 'editar') {
        
        $codigo_id = $_REQUEST['codigo_id'];
        $codigo_id_original = $codigo_id;

        $stmt = $conn->prepare("SELECT codigo_id, motorista_cpf, descricao, peso, volume, status FROM Remessa WHERE codigo_id = ?");
        $stmt->bind_param("s", $codigo_id);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if ($res->num_rows > 0) {
            $row = $res->fetch_object();
            
            $motorista_cpf = $row->motorista_cpf;
            $descricao = $row->descricao;
            $peso = $row->peso;
            $volume = $row->volume;
            $status = $row->status;

            $titulo_form = 'Editar Remessa: ' . $codigo_id;
            $acao_form = 'salvar-edicao';
        } else {
            print "<p class='alert alert-danger'>Remessa não encontrada.</p>";
            print "<script>location.href='index.php?tabela=remessa&acao=listar';</script>"; 
            exit;
        }
        $stmt->close();
    }
    
    $motoristas_res = $conn->query("SELECT cpf, nome_motorista FROM Motorista ORDER BY nome_motorista ASC");
?>

<h1><?php print $titulo_form; ?></h1>

<form action="index.php?tabela=remessa&acao=<?php print $acao_form; ?>" method="POST">
    
    <input type="hidden" value="<?php print $acao_form; ?>" name="acao"> 

    <?php if ($acao_form == 'salvar-edicao'): ?>
        <input type="hidden" value="<?php print $codigo_id_original; ?>" name="codigo_id_original">
    <?php endif; ?>

    <div class="mb-3">
        <label for="codigo_id">Código da Remessa</label>
        <input type="text" class="form-control" name="codigo_id" id="codigo_id"
        value="<?php print $codigo_id; ?>" required
        <?php if ($acao_form == 'salvar-edicao'): ?> readonly <?php endif; ?>>
    </div>

    <div class="mb-3">
        <label for="motorista_cpf">Motorista</label>
        <select class="form-control" name="motorista_cpf" id="motorista_cpf">
            <option value="">Nenhum Motorista Atribuído</option>
            
            <?php while($motorista = $motoristas_res->fetch_object()): ?>
                <option value="<?php print $motorista->cpf; ?>"
                    <?php if ($motorista->cpf == $motorista_cpf) print 'selected'; ?>>
                    <?php print $motorista->nome_motorista; ?> (CPF: <?php print $motorista->cpf; ?>)
                </option>
            <?php endwhile; ?>
            
        </select>
    </div>
    
    <div class="mb-3">
        <label for="descricao">Descrição</label>
        <textarea class="form-control" name="descricao" id="descricao" required><?php print $descricao; ?></textarea>
    </div>
    
    <div class="mb-3">
        <label for="peso">Peso (KG)</label>
        <input type="number" step="0.01" class="form-control" name="peso" id="peso"
        value="<?php print number_format((float)$peso, 2, '.', ''); ?>" required>
    </div>
    
    <div class="mb-3">
        <label for="volume">Volume (M³)</label>
        <input type="number" step="0.01" class="form-control" name="volume" id="volume"
        value="<?php print number_format((float)$volume, 2, '.', ''); ?>" required>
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
            <?php print ($acao_form == 'cadastrar' ? 'Cadastrar Remessa' : 'Salvar Alterações'); ?>
        </button>
    </div>
</form>
<?php if ($acao_form == 'salvar-edicao'): 
            $remessa_pk = $codigo_id;
?>
    
    <hr class="my-5">
    <h2>Gerenciar Pedidos Atribuídos</h2>
    
    <?php
        $sql_atribuidos = "
            SELECT 
                p.id, 
                c.nome AS nome_cliente, 
                p.data_pedido, 
                p.status
            FROM Pedido p
            INNER JOIN PedidoRemessa pr ON p.id = pr.pedido_id
            INNER JOIN Cliente c ON p.cliente_id = c.id
            WHERE pr.remessa_codigo_id = '{$remessa_pk}'
            ORDER BY p.id DESC";
            
        $res_atribuidos = $conn->query($sql_atribuidos);
        
        if ($res_atribuidos && $res_atribuidos->num_rows > 0) {
            print"<table class='table table-sm table-bordered table-striped'>
                <thead>
                    <tr>
                        <th>ID Pedido</th>
                        <th>Cliente</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th>Desvincular</th>
                    </tr>
                </thead>
                <tbody>";

                while($row_atrib = $res_atribuidos->fetch_object()){
                    print"<tr>
                        <td>".$row_atrib->id."</td>
                        <td>".$row_atrib->nome_cliente."</td>
                        <td>".date('d/m/Y', strtotime($row_atrib->data_pedido))."</td>
                        <td>".$row_atrib->status."</td>
                        <td>
                            <form action='index.php?tabela=pedidoremessa&acao=desvincular' method='POST' class='d-inline' 
                                  onsubmit=\"return confirm('Tem certeza que deseja desvincular o Pedido ".$row_atrib->id." desta remessa?');\">
                                
                                <input type='hidden' name='acao' value='desvincular'> 
                                <input type='hidden' name='pedido_id' value='".$row_atrib->id."'> 
                                <input type='hidden' name='remessa_codigo_id' value='{$remessa_pk}'> 

                                <button type='submit' class='btn btn-sm btn-warning'>
                                    Desvincular
                                </button>
                            </form>
                        </td>
                    </tr>";
                }
            print"</tbody></table>";
        } else {
            print"<p class='alert alert-warning'>Nenhum pedido atribuído a esta remessa.</p>";
        }
    ?>

    <hr class="my-5">
    <h3>Atribuir Novos Pedidos</h3>

    <?php
        $sql_disponiveis = "
        SELECT 
        p.id, 
        c.nome AS nome_cliente,
        p.data_pedido,
        p.status
        FROM Pedido p
        INNER JOIN Cliente c ON p.cliente_id = c.id
        LEFT JOIN PedidoRemessa pr ON p.id = pr.pedido_id AND pr.remessa_codigo_id = '{$remessa_pk}'
        WHERE pr.remessa_codigo_id IS NULL 
        ORDER BY p.id DESC
        LIMIT 20"; // Limitar para não sobrecarregar a lista

        $res_disp = $conn->query($sql_disponiveis);
        
        if ($res_disp && $res_disp->num_rows > 0) {
            print"<p>Selecione os pedidos que deseja incluir na remessa (máximo 20 exibidos):</p>";
            
            print"<form action='index.php?tabela=pedidoremessa&acao=atribuir' method='POST'>";
            print"  <input type='hidden' name='remessa_codigo_id' value='{$remessa_pk}'>";
            print"  <input type='hidden' name='acao' value='atribuir'>";

            print"<table class='table table-sm table-bordered table-hover'>
                <thead>
                    <tr>
                        <th>ID Pedido</th>
                        <th>Cliente</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th>Atribuir</th>
                    </tr>
                </thead>
                <tbody>";

                while($row_disp = $res_disp->fetch_object()){
                    print"<tr>
                        <td>".$row_disp->id."</td>
                        <td>".$row_disp->nome_cliente."</td>
                        <td>".date('d/m/Y', strtotime($row_disp->data_pedido))."</td>
                        <td>".$row_disp->status."</td>
                        <td>
                            <button type='submit' name='pedido_id' value='".$row_disp->id."' class='btn btn-sm btn-primary'>
                                Atribuir
                            </button>
                        </td>
                    </tr>";
                }
            print"</tbody></table>";
            print"</form>";

        } else {
            print"<p class='alert alert-success'>Todos os pedidos disponíveis já foram atribuídos a esta remessa ou não há pedidos.</p>";
        }
    ?>

<?php endif; ?>