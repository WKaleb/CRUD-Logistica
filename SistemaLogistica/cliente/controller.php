<?php
$acao = $_REQUEST["acao"] ?? 'listar'; 

switch($acao){
    case "novo":
    case "editar":
        include("cliente/form.php");
        break;

    case "listar":
        include("cliente/lista.php");
        break;

    case "cadastrar":
    case "salvar-edicao":
    case "excluir":

        $acao_salvar = $_REQUEST['acao'];

        if ($acao_salvar == 'cadastrar') {
            $nome = $_POST["nome"];
            $cpf = !empty($_POST["cpf"]) ? $_POST["cpf"] : null;
            $cnpj = !empty($_POST["cnpj"]) ? $_POST["cnpj"] : null;
            $email = $_POST["email"];
            // $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);
            $telefone = $_POST["telefone"];

            $stmt = $conn->prepare("INSERT INTO cliente (nome, cpf, cnpj, email, telefone) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nome, $cpf, $cnpj, $email, $telefone);
            $res = $stmt->execute();
            $stmt->close();

             if ($res) {
                print "<script>alert('Cliente cadastrado com sucesso!');</script>";
            } else {
                print "<script>alert('Erro ao cadastrar cliente: " . $conn->error . "');</script>";
            }

        } elseif ($acao_salvar == 'salvar-edicao') {
            $id = $_POST["id"]; 
            $nome = $_POST["nome"];
            $cpf = !empty($_POST["cpf"]) ? $_POST["cpf"] : null;
            $cnpj = !empty($_POST["cnpj"]) ? $_POST["cnpj"] : null;
            $email = $_POST["email"];
            // $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);
            $telefone = $_POST["telefone"];
                        
            // if (empty($_POST["senha"])) {
            //     $sql = "UPDATE usuarios SET nome=?, email=?, data_nasc=? WHERE id=?";
            //     $stmt = $conn->prepare($sql);
            //     $stmt->bind_param("sssi", $nome, $email, $data_nasc, $id);
            // } else {
            //     $senha_hash = password_hash($_POST["senha"], PASSWORD_DEFAULT);
                $sql = "UPDATE cliente SET nome=?, cpf=?, cnpj=?, email=?, telefone=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssssi", $nome, $cpf, $cnpj, $email, $telefone, $id);
            // }
            
            $res = $stmt->execute();
            $stmt->close();

            if ($res) {
                print "<script>alert('Cliente editado com sucesso!');</script>";
            } else {
                print "<script>alert('Erro ao editar cliente: " . $conn->error . "');</script>";
            }
            break;

        } elseif ($acao_salvar == 'excluir') {
            $id = $_POST["id"];

            $stmt = $conn->prepare("DELETE FROM cliente WHERE id=?");
            $stmt->bind_param("i", $id);
            $res = $stmt->execute();
            $stmt->close();

            if ($res) {
                print "<script>alert('Cliente excluído com sucesso!');</script>";
            } else {
                print "<script>alert('Erro ao excluir cliente: " . $conn->error . "');</script>";
            }
            break;
        }
        
        print "<script>location.href='index.php?tabela=cliente&acao=listar';</script>"; 
        break;
    
    default: 
        include("cliente/lista.php");
        break;
}

?>