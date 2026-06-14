<?php
// Configurações do Banco de Dados no XAMPP
$host = "localhost";
$banco = "grafica_db";
$usuario = "root";
$senha = ""; 

// Define que a resposta deste arquivo será sempre um JSON
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta e limpa os dados do formulário
    $nome = htmlspecialchars(trim($_POST['nome'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $mensagem = htmlspecialchars(trim($_POST['mensagem'] ?? ''));

    // Validação simples dos campos
    if (empty($nome) || empty($email) || empty($mensagem)) {
        echo json_encode(["sucesso" => false, "mensagem" => "Por favor, preencha todos os campos."]);
        exit;
    }

    try {
        // Conecta ao banco de dados usando PDO
        $conexao = new PDO("mysql:host=$host;dbname=$banco;charset=utf8", $usuario, $senha);
        $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Prepara a consulta SQL
        $sql = "INSERT INTO orcamentos (nome, email, mensagem) VALUES (:nome, :email, :mensagem)";
        $stmt = $conexao->prepare($sql);

        // Vincula os valores
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':mensagem', $mensagem);

        // Executa a gravação
        if ($stmt->execute()) {
            echo json_encode(["sucesso" => true, "mensagem" => "Solicitação de orçamento salva com sucesso no banco de dados!"]);
        } else {
            echo json_encode(["sucesso" => false, "mensagem" => "Erro ao salvar os dados no banco."]);
        }

    } catch (PDOException $e) {
        // Retorna o erro do banco de dados de forma amigável para o JSON
        echo json_encode(["sucesso" => false, "mensagem" => "Erro de conexão: " . $e->getMessage()]);
    }

} else {
    echo json_encode(["sucesso" => false, "mensagem" => "Método de requisição inválido."]);
    exit;
}
?>
