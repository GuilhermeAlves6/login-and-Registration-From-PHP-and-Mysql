<?php
$host = 'localhost';
$user = 'root';
$pass = 'passar a senha do mysql aqui';
$db   = 'mysql'; // O banco 'mysql' sempre existe por padrão

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    echo "<h1>Sucesso!</h1>";
    echo "O PHP conseguiu se conectar ao seu MySQL nativo na porta 3306.";
} catch (PDOException $e) {
    echo "<h1>Erro na conexão:</h1> " . $e->getMessage();
}
?>