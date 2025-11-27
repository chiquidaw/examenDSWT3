<?php
namespace Jsalas\Workshop\DAO;

use Jsalas\Workshop\Models\Reservation;

class ReservationsDAO {
    public function __construct(
        private \PDO $conn
    ) {}

    public function getAll(): array {
        $reservations = [];
        $sql = "SELECT * FROM reservations";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $registers = $stmt->fetchAll();
        foreach ($registers as $register) {
            $reservations[] = new Reservation(
                $register['user_id'],
                $register['workshop_id'],
                $register['persons']
            );
        }
        return $reservations;
    }

    public function get(int $workshop_id): ?Reservation {
        $sql = "SELECT * FROM reservations WHERE workshop_id = :workshop_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':workshop_id' => $workshop_id]);
        $register = $stmt->fetch();
        if ($register) {
            return new Reservation(
                $register['user_id'],
                $register['workshop_id'],
                $register['persons']
            );
        }
        return null;
    }

    public function getPersons(int $workshop_id): int {
        $sql = "SELECT SUM(persons) AS total FROM reservations WHERE workshop_id = :workshop_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':workshop_id' => $workshop_id]);
        $register = $stmt->fetch();
        return $register['total'];
        
    }
}