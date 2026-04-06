<?php
$host = 'localhost';
$user = 'root';
$pass = 'passar a senha do mysql aqui';
$db   = 'login_register';
$port = 3306;

// Criando a conexão usando MySQLi para ser compatível com seu registration.php
$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Erro na conexão: " . mysqli_connect_error());
}

// Opcional: apenas para teste inicial, você pode remover o echo depois
//echo "Conectado com sucesso ao banco de dados!"; 
?>