<?php
require_once "conecta.php";

session_unset();
session_destroy();

header("Location: index.php");
exit;
