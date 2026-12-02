
<?php
<<<<<<< HEAD
session_start(); // Inicia a sessão em todas as páginas que incluírem este arquivo

// Configurações do banco de dados MySQL
$host = "127.0.0.1";
$banco = "sistema";
$usuario = "root";
$senha = "";

// Conexão com o banco de dados usando PDO
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
=======
session_start();

// Dados de conexão com o banco de dados
$host = 'localhost';
$dbname = 'sistema';
$user = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
>>>>>>> 4da80d7dcb9f31055e248a2fe2727593df23ece6
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

<<<<<<< HEAD
    // Opcional: configuração que retorna os dados como array associativo por padrão
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Erro de conexão com o banco de dados: " . $e->getMessage();
    exit;
}
=======
} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>
>>>>>>> 4da80d7dcb9f31055e248a2fe2727593df23ece6
