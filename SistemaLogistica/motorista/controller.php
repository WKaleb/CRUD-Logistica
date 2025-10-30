<?php
$acao = $_REQUEST["acao"] ?? 'listar'; 

switch($acao){
    case "novo":
    case "editar":
        include("motorista/form.php");
        break;

    case "listar":
        include("motorista/lista.php");
        break;

    case "cadastrar":
    case "salvar-edicao":
    case "excluir":

        $acao_salvar = $_REQUEST['acao']; 

        if ($acao_salvar == 'cadastrar') {
            
            $cpf = $_POST["cpf"];
            $nome_motorista = $_POST["nome_motorista"];
            $cnh_motorista = $_POST["cnh_motorista"];

            $stmt = $conn->prepare("INSERT INTO Motorista (cpf, nome_motorista, cnh_motorista) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $cpf, $nome_motorista, $cnh_motorista); 
            $res = $stmt->execute();
            $stmt->close();

            if ($res) {
                print "<script>alert('Motorista cadastrado com sucesso!');</script>";
            } else {
                print "<script>alert('Erro ao cadastrar motorista: " . $conn->error . "');</script>";
            }

        } elseif ($acao_salvar == 'salvar-edicao') {
            
            $cpf = $_POST["cpf_original"];
            $nome_motorista = $_POST["nome_motorista"];
            $cnh_motorista = $_POST["cnh_motorista"];
            
            $sql = "UPDATE motorista SET nome_motorista=?, cnh_motorista=? WHERE cpf=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $nome_motorista, $cnh_motorista, $cpf);
            
            $res = $stmt->execute();
            $stmt->close();

            if ($res) {
                print "<script>alert('Motorista editado com sucesso!');</script>";
            } else {
                print "<script>alert('Erro ao editar motorista: " . $conn->error . "');</script>";
            }

        } elseif ($acao_salvar == 'excluir') {
            
            $cpf = $_POST["cpf"];

            $stmt = $conn->prepare("DELETE FROM Motorista WHERE cpf=?");
            $stmt->bind_param("s", $cpf);
            $res = $stmt->execute();
            $stmt->close();

            if ($res) {
                print "<script>alert('Motorista excluído com sucesso!');</script>";
            } else {
                print "<script>alert('Erro ao excluir motorista (Pode haver Remessas vinculadas): " . $conn->error . "');</script>";
            }
        }
        
        print "<script>location.href='index.php?tabela=motorista&acao=listar';</script>"; 
        break;
    
    default: 
        include("motorista/lista.php");
        break;
}
?>