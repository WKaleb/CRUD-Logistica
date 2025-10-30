<?php
$acao = $_REQUEST["acao"] ?? 'listar'; 

switch($acao){
    case "novo":
    case "editar":
        include("remessa/form.php");
        break;

    case "listar":
        include("remessa/lista.php");
        break;

    case "cadastrar":
    case "salvar-edicao":
    case "excluir":

        $acao_salvar = $_REQUEST['acao']; 

        $motorista_cpf = $_POST["motorista_cpf"] ?? null; // Pode ser null se não for obrigatório no formulário
        $descricao = $_POST["descricao"];
        $peso = $_POST["peso"];
        $volume = $_POST["volume"];
        $status = $_POST["status"];

        if ($acao_salvar == 'cadastrar') {
            
            $codigo_id = $_POST["codigo_id"]; // PK, precisa ser fornecida!
            $stmt = $conn->prepare("INSERT INTO Remessa (codigo_id, motorista_cpf, descricao, peso, volume, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssdds", $codigo_id, $motorista_cpf, $descricao, $peso, $volume, $status); 
            $res = $stmt->execute();
            $stmt->close();

            if ($res) {
                print "<script>alert('Remessa cadastrada com sucesso!');</script>";
            } else {
                print "<script>alert('Erro ao cadastrar remessa: " . $conn->error . "');</script>";
                print "<script>location.href='index.php?tabela=remessa&acao=novo';</script>"; 
            }

        } elseif ($acao_salvar == 'salvar-edicao') {
            
            $codigo_id = $_POST["codigo_id_original"]; // PK do WHERE

            $sql = "UPDATE Remessa SET motorista_cpf=?, descricao=?, peso=?, volume=?, status=? WHERE codigo_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sddsss", $motorista_cpf, $descricao, $peso, $volume, $status, $codigo_id);
            
            $res = $stmt->execute();
            $stmt->close();

            if ($res) {
                print "<script>alert('Remessa editada com sucesso!');</script>";
                print "<script>location.href='index.php?tabela=remessa&acao=listar';</script>";
            } else {
                print "<script>alert('Erro ao editar remessa: " . $conn->error . "');</script>";
                // Redireciona de volta para a EDIÇÃO (mantendo o ID/PK)
                print "<script>location.href='index.php?tabela=remessa&acao=editar&codigo_id={$codigo_id}';</script>"; 
            }

        } elseif ($acao_salvar == 'excluir') {
            
            $codigo_id = $_POST["codigo_id"];

            $stmt = $conn->prepare("DELETE FROM Remessa WHERE codigo_id=?");
            $stmt->bind_param("s", $codigo_id);
            $res = $stmt->execute();
            $stmt->close();

            if ($res) {
                print "<script>alert('Remessa excluída com sucesso!');</script>";
            } else {
                // Aviso sobre chaves estrangeiras (PedidoRemessa)
                print "<script>alert('Erro ao excluir remessa (Pode haver Pedidos vinculados): " . $conn->error . "');</script>";
            }
        }
        
        // Redirecionamento final (em caso de sucesso ou após um erro que já redirecionou)
        print "<script>location.href='index.php?tabela=remessa&acao=listar';</script>"; 
        break;
    
    default: 
        include("remessa/lista.php");
        break;
}
?>