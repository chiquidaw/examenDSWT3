<?php
// Modificar un taller

use Jsalas\Workshop\DAO\WorkshopDAO;

require_once '../bootstrap.php';
//accessControl($user, 'admin');
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    die('El id no es válido.');
}

$id = $_POST['id'];

if (isset($_POST['name'], $_POST['description'])) {
    $workshopDAO = new WorkshopDAO($conn);

    //Obtengo el taller:
    $workshop = $workshopDAO->get($id);

    // Modifico los datos:
    $workshop->setName($_POST['name']);
    $workshop->setDescription($_POST['description']);

    // Guardo el taller:
    $workshopDAO->update($workshop);

}


header('Location: workshopList.php');
exit();