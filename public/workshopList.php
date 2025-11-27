<?php

use Jsalas\Workshop\DAO\ReservationsDAO;
use Jsalas\Workshop\DAO\WorkshopDAO;

require_once '../bootstrap.php';

$workshopDAO = new WorkshopDAO($conn);
$workshops = $workshopDAO->getAll();



$titulo ="Listado de talleres";
include '../src/views/header.php';
?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Titulo</th>
                <th>Descripcion</th>
                <th>Nº de reservas</th>
                <th>Crear reserva</th>
                <th>Editar Taller</th>
                <th>Eliminar Taller</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($workshops as $workshop): 
                $reservationsDAO = new ReservationsDAO($conn);
                $reservation = $reservationsDAO->getPersons($workshop->getId());
            ?>
                <tr>
                    <td><?= $workshop->getId() ?></td>
                    <td><?= htmlspecialchars($workshop->getName()) ?></td>
                    <td><?= $workshop->getDescription() ?></td>
                    <td><?= $reservation ?></td>
                    <td><a href="reservationCreate.php?id=<?= $workshop->getId(); ?>">Crear</a></td>
                    <td><a href="editWorkshop.php?id=<?= $workshop->getId(); ?>">Editar</a></td>
                    <td><a href="deleteWorkshop.php?id=<?= $workshop->getId(); ?>">Eliminar</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php
include '../src/views/footer.php';
?>