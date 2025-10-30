<?php
$acao = $_REQUEST["acao"] ?? 'listar'; 
$cliente_id = $_REQUEST["cliente_id"] ?? die("<p class='alert alert-danger'>ID do Cliente ausente.</p>");

switch($acao){
    case "novo":
    case "editar":
        include("endereco/form.php");
        break;

    case "listar":
        header("Location: index.php?tabela=cliente&acao=editar&id={$cliente_id}");
        exit;
        break;

    case "cadastrar":
    case "salvar-edicao":
    case "excluir":
        
        $acao_salvar = $_REQUEST['acao']; 
        $tabela_alvo = 'endereco'; // Para facilitar a reutilização de código

        if ($acao_salvar == 'cadastrar') {
            
            $cep = $_POST["cep"];
            $logradouro = $_POST["logradouro"];
            $numero = $_POST["numero"];
            $bairro = $_POST["bairro"];
            $cidade = $_POST["cidade"];
            $estado = $_POST["estado"];
            $tipo = $_POST["tipo"];

            $stmt = $conn->prepare("INSERT INTO Endereco (cliente_id, cep, logradouro, numero, bairro, cidade, estado, tipo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssssss", $cliente_id, $cep, $logradouro, $numero, $bairro, $cidade, $estado, $tipo); 
            $res = $stmt->execute();
            $stmt->close();

            $msg = $res ? "Endereço cadastrado com sucesso!" : "Erro ao cadastrar endereço: " . $conn->error;
            print "<script>alert('{$msg}');</script>";

        } elseif ($acao_salvar == 'salvar-edicao') {
            
            $id = $_POST["id"]; // ID do Endereço
            $cep = $_POST["cep"];
            $logradouro = $_POST["logradouro"];
            $numero = $_POST["numero"];
            $bairro = $_POST["bairro"];
            $cidade = $_POST["cidade"];
            $estado = $_POST["estado"];
            $tipo = $_POST["tipo"];
            
            $sql = "UPDATE Endereco SET cep=?, logradouro=?, numero=?, bairro=?, cidade=?, estado=?, tipo=? WHERE id=? AND cliente_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssssii", $cep, $logradouro, $numero, $bairro, $cidade, $estado, $tipo, $id, $cliente_id);
            
            $res = $stmt->execute();
            $stmt->close();

            $msg = $res ? "Endereço editado com sucesso!" : "Erro ao editar endereço: " . $conn->error;
            print "<script>alert('{$msg}');</script>";

        } elseif ($acao_salvar == 'excluir') {
            
            $id = $_POST["id"];

            $stmt = $conn->prepare("DELETE FROM Endereco WHERE id=? AND cliente_id=?");
            $stmt->bind_param("ii", $id, $cliente_id);
            $res = $stmt->execute();
            $stmt->close();

            $msg = $res ? "Endereço excluído com sucesso!" : "Erro ao excluir endereço: " . $conn->error;
            print "<script>alert('{$msg}');</script>";
        }
        
        print "<script>location.href='index.php?tabela=cliente&acao=editar&id={$cliente_id}';</script>"; 
        break;
    
    default: 
        header("Location: index.php?tabela=cliente&acao=editar&id={$cliente_id}");
        exit;
        break;
}
?>