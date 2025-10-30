<?php
$acao = $_REQUEST["acao"] ?? die("<p class='alert alert-danger'>Ação ausente.</p>"); 

$remessa_codigo_id = $_REQUEST["remessa_codigo_id"] ?? die("<p class='alert alert-danger'>ID da Remessa ausente.</p>");

$pedido_id = $_REQUEST["pedido_id"] ?? $_POST["pedido_id"] ?? die("<p class='alert alert-danger'>ID do Pedido ausente.</p>");


switch($acao){
    
    case "atribuir": // INSERT
        
        $stmt = $conn->prepare("INSERT INTO PedidoRemessa (pedido_id, remessa_codigo_id) VALUES (?, ?)");
        $stmt->bind_param("is", $pedido_id, $remessa_codigo_id); 
        $res = $stmt->execute();
        $stmt->close();

        $msg = $res ? "Pedido atribuído à remessa com sucesso!" : "Erro ao atribuir pedido (Pode já estar atribuído): " . $conn->error;
        print "<script>alert('{$msg}');</script>";

        break;
        
    case "desvincular": 
        
        $stmt = $conn->prepare("DELETE FROM PedidoRemessa WHERE pedido_id=? AND remessa_codigo_id=?");
        $stmt->bind_param("is", $pedido_id, $remessa_codigo_id);
        $res = $stmt->execute();
        $stmt->close();

        $msg = $res ? "Pedido desvinculado da remessa com sucesso!" : "Erro ao desvincular pedido: " . $conn->error;
        print "<script>alert('{$msg}');</script>";

        break;
        
    default:
        $msg = "Ação de junção desconhecida.";
        print "<script>alert('{$msg}');</script>";
        break;
}

print "<script>location.href='index.php?tabela=remessa&acao=editar&codigo_id={$remessa_codigo_id}';</script>"; 
exit;

?>