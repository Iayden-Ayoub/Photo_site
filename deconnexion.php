<?php
session_start();
require_once 'my_basse.php';

session_destroy();
header('location:connexion.php');

?>