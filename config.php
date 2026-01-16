<?php
$dbHost = "localhost";
$dbUsername = "root";
$dbPassword = ""; // Geralmente vazio no XAMPP
$dbName = "formulario-luis";

$conexao = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

// // Verificamos apenas se deu erro
// if ($conexao->connect_error) 

//     {
//         echo "erro";
//     }

//     else{
//         echo "conexao efetuada";
//     }
?>