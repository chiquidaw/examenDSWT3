<?php

use Jsalas\Workshop\DAO\WorkshopDAO;

require_once '../bootstrap.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('El id no es válido.');
}

$id = $_GET['id'];

$workshopDAO = new WorkshopDAO($conn);
$workshopDAO->delete($id);

// Vuelve a mostrar la tabla
header('Location: workshopList.php');
exit();
