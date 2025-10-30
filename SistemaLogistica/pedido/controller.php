<?php
$acao = $_REQUEST["acao"] ?? 'listar'; 

switch($acao){
    case "novo":
    case "editar":
        include("pedido/form.php");
        break;

    case "listar":
        include("pedido/lista.php");
        break;

    case "cadastrar":
    case "salvar-edicao":
    case "excluir":

        $acao_salvar = $_REQUEST['acao']; 
        $cliente_id = $_POST["cliente_id"];
        $data_pedido = $_POST["data_pedido"];
        $valor_total = $_POST["valor_total"];
        $status = $_POST["status"];

        if ($acao_salvar == 'cadastrar') {
            
            $stmt = $conn->prepare("INSERT INTO Pedido (cliente_id, data_pedido, valor_total, status) VALUES (?, ?, ?, ?)");
            // 'isds': Integer (cliente_id), String (data), Double/Decimal (valor_total), String (status)
            $stmt->bind_param("isds", $cliente_id, $data_pedido, $valor_total, $status); 
            $res = $stmt->execute();
            $stmt->close();

            if ($res) {
                print "<script>alert('Pedido cadastrado com sucesso!');</script>";
            } else {
                print "<script>alert('Erro ao cadastrar pedido: " . $conn->error . "');</script>";
                print "<script>location.href='index.php?tabela=pedido&acao=novo';</script>";
            }

        } elseif ($acao_salvar == 'salvar-edicao') {
            
            $id = $_POST["id"];
            $sql = "UPDATE Pedido SET cliente_id=?, data_pedido=?, valor_total=?, status=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isdsi", $cliente_id, $data_pedido, $valor_total, $status, $id);
            
            $res = $stmt->execute();
            $stmt->close();

            if ($res) {
                print "<script>alert('Pedido editado com sucesso!');</script>";
                print "<script>location.href='index.php?tabela=pedido&acao=listar';</script>";
            } else {
                print "<script>alert('Erro ao editar pedido: " . $conn->error . "');</script>";
                print "<script>location.href='index.php?tabela=pedido&acao=editar&id={$id}';</script>";
            }

        } elseif ($acao_salvar == 'excluir') {
            
            $id = $_POST["id"];

            $stmt = $conn->prepare("DELETE FROM Pedido WHERE id=?");
            $stmt->bind_param("i", $id);
            $res = $stmt->execute();
            $stmt->close();

            if ($res) {
                print "<script>alert('Pedido excluído com sucesso!');</script>";
            } else {
                // Aviso sobre chaves estrangeiras (ItemPedido, PedidoRemessa)
                print "<script>alert('Erro ao excluir pedido (Pode haver Itens ou Remessas vinculadas): " . $conn->error . "');</script>";
            }
        }
        
        // Redirecionamento final
        print "<script>location.href='index.php?tabela=pedido&acao=listar';</script>"; 
        break;
    
    default: 
        include("pedido/lista.php");
        break;
}
?>