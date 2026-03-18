<?php
session_start();
session_unset(); // Remove todas as variáveis da sessão
session_destroy(); // Encerra a sessão

header("Location: login.php"); // Redireciona para a página de login
exit;
?>