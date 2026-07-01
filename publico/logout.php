<?php
require_once 'funcoes.php';

session_unset();
session_destroy();

session_start();
definirMensagem('sucesso', 'Você saiu da sua conta.');

header('Location: login.php');
exit;
