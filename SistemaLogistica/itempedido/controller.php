<?php
$acao = $_REQUEST["acao"] ?? 'listar'; 
$pedido_id = $_REQUEST["pedido_id"] ?? die("<p class='alert alert-danger'>ID do Pedido ausente.</p>");

switch($acao){
    case "novo":
    case "editar":
        include("itempedido/form.php");
        break;

    case "cadastrar":
    case "salvar-edicao":
    case "excluir":
        
        $acao_salvar = $_REQUEST['acao']; 

        if ($acao_salvar == 'cadastrar') {
            
            $nome_item = $_POST["nome_item"];
            $quantidade = $_POST["quantidade"];
            $valor_unitario = $_POST["valor_unitario"];

            $stmt = $conn->prepare("INSERT INTO ItemPedido (pedido_id, nome_item, quantidade, valor_unitario) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isid", $pedido_id, $nome_item, $quantidade, $valor_unitario); 
            $res = $stmt->execute();
            $stmt->close();

            $msg = $res ? "Item cadastrado com sucesso!" : "Erro ao cadastrar item: " . $conn->error;
            print "<script>alert('{$msg}');</script>";

        } elseif ($acao_salvar == 'salvar-edicao') {
            
            $id = $_POST["id"]; // ID do ItemPedido
            $nome_item = $_POST["nome_item"];
            $quantidade = $_POST["quantidade"];
            $valor_unitario = $_POST["valor_unitario"];
            
            $sql = "UPDATE ItemPedido SET nome_item=?, quantidade=?, valor_unitario=? WHERE id=? AND pedido_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sidii", $nome_item, $quantidade, $valor_unitario, $id, $pedido_id);
            
            $res = $stmt->execute();
            $stmt->close();

            $msg = $res ? "Item editado com sucesso!" : "Erro ao editar item: " . $conn->error;
            print "<script>alert('{$msg}');</script>";

        } elseif ($acao_salvar == 'excluir') {
            
            $id = $_POST["id"];

            $stmt = $conn->prepare("DELETE FROM ItemPedido WHERE id=? AND pedido_id=?");
            $stmt->bind_param("ii", $id, $pedido_id);
            $res = $stmt->execute();
            $stmt->close();

            $msg = $res ? "Item excluído com sucesso!" : "Erro ao excluir item: " . $conn->error;
            print "<script>alert('{$msg}');</script>";
        }
        
        print "<script>location.href='index.php?tabela=pedido&acao=editar&id={$pedido_id}';</script>"; 
        break;
    
    default: 
        header("Location: index.php?tabela=pedido&acao=editar&id={$pedido_id}");
        exit;
        break;
}
?>