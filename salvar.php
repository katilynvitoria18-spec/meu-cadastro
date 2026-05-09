<?php

$host = "localhost";
$banco = "cadastro_db";
$usuario = "root";
$senha = "";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8",
        $usuario,
        $senha
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senhaRecebida = $_POST['senha'];

    $senhaCriptografada = password_hash(
        $senhaRecebida,
        PASSWORD_DEFAULT
    );

    $sql = "INSERT INTO usuarios (nome, email, senha)
            VALUES (:nome, :email, :senha)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':senha' => $senhaCriptografada
    ]);

    
    echo json_encode([
        "status" => "sucesso",
        "msg" => "Cadastrado!"
    ]);

} catch (PDOException $erro) {

    echo json_encode([
        "status" => "erro",
        "msg" => $erro->getMessage()
    ]);

}

?>