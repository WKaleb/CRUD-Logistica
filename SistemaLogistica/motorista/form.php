<?php
    $cpf = ''; 
    $cpf_original = ''; // Para usar na cláusula WHERE do UPDATE
    $nome_motorista = '';
    $cnh_motorista = '';
    $titulo_form = 'Novo Motorista';
    $acao_form = 'cadastrar'; 

    if (isset($_REQUEST['acao']) && $_REQUEST['acao'] == 'editar') {
        
        if (!isset($_REQUEST['cpf'])) {
            print "<p class='alert alert-danger'>CPF do Motorista não fornecido para edição.</p>";
            print "<script>location.href='index.php?tabela=motorista&acao=listar';</script>"; 
            exit;
        }
        
        $cpf = $_REQUEST['cpf'];
        $cpf_original = $cpf; 
        $stmt = $conn->prepare("SELECT cpf, nome_motorista, cnh_motorista FROM Motorista WHERE cpf = ?");
        $stmt->bind_param("s", $cpf);
        $stmt->execute();
        
        $res = $stmt->get_result();
        
        if ($res->num_rows > 0) {
            $row = $res->fetch_object();
            
            $nome_motorista = $row->nome_motorista;
            $cnh_motorista = $row->cnh_motorista;

            $titulo_form = 'Editar Motorista (CPF: ' . $cpf . ')';
            $acao_form = 'salvar-edicao'; 
            
        } else {
            print "<p class='alert alert-danger'>Motorista não encontrado.</p>";
            print "<script>location.href='index.php?tabela=motorista&acao=listar';</script>"; 
            exit;
        }
        $stmt->close();
    }
?>

<h1><?php print $titulo_form; ?></h1>

<form action="index.php?tabela=motorista&acao=<?php print $acao_form; ?>" method="POST">
    
    <input type="hidden" value="<?php print $acao_form; ?>" name="acao"> 

    <?php if ($acao_form == 'salvar-edicao'): ?>
        <input type="hidden" value="<?php print $cpf_original; ?>" name="cpf_original">
    <?php endif; ?>

    <div class="mb-3">
        <label for="cpf">CPF</label>
        <input type="text" class="form-control" name="cpf" id="cpf"
        value="<?php print $cpf; ?>" required 
        <?php if ($acao_form == 'salvar-edicao'): ?> readonly <?php endif; ?> > 
        </div>
    
    <div class="mb-3">
        <label for="nome_motorista">Nome do Motorista</label>
        <input type="text" class="form-control" name="nome_motorista" id="nome_motorista"
        value="<?php print $nome_motorista; ?>" required>
    </div>
    
    <div class="mb-3">
        <label for="cnh_motorista">CNH</label>
        <input type="text" class="form-control" name="cnh_motorista" id="cnh_motorista"
        value="<?php print $cnh_motorista; ?>" required>
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-primary">
            <?php print ($acao_form == 'cadastrar' ? 'Cadastrar Motorista' : 'Salvar Alterações'); ?>
        </button>
    </div>
</form>