<?php

use Jsalas\Workshop\DAO\WorkshopDAO;

require_once '../bootstrap.php';
//accessControl($user, 'admin');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('El id no es válido.');
}

$id = $_GET['id'];

$workshopDAO = new WorkshopDAO($conn);
$workshopDetail = $workshopDAO->get($id);

if (!$workshopDetail) {
    die("Taller no encontrado.");
}

$titulo ="Formulario para modificar el taller con id = " . $id;
include '../src/views/header.php';
?>
    <form action="updateWorkshop.php" method="post">
        <input type="hidden" name="id" value="<?= $id ?>">
        <p>
            <label for="name">Nombre: </label>
            <input type="text" name="name" id="name" required value="<?= $workshopDetail->getName() ?>">
        </p>
        <p>
            <label for="description">Descripción:</label>
            <input type="text" name="description" id="description" required value="<?= $workshopDetail->getDescription() ?>">
        </p>
        <p>
            <button type="submit">Modificar</button>
        </p>
    </form>
<?php
include '../src/views/footer.php';
?>