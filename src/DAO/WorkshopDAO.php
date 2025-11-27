<?php
namespace Jsalas\Workshop\DAO;

use Jsalas\Workshop\Models\Workshop;

class WorkshopDAO {
    public function __construct(
        private \PDO $conn
    ) {}

    public function getAll(): array {
        $workshops = [];
        $sql = "SELECT * FROM workshops";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $registers = $stmt->fetchAll();
        foreach ($registers as $register) {
            $workshops[] = new Workshop(
                $register['id'],
                $register['name'],
                $register['description']
            );
        }
        return $workshops;
    }

    public function get(int $id): ?Workshop {
        $sql = "SELECT * FROM workshops WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        $register = $stmt->fetch();
        if ($register) {
            return new Workshop(
                $register['id'],
                $register['name'],
                $register['description']
            );
        }
        return null;
    }

    public function delete(int $id): void {
            $sql = "DELETE FROM workshops WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute(['id' => $id]);
    }

    public function update(Workshop $workshop) {
        $sql = "UPDATE workshops SET name=:name, description=:description WHERE id=:id";
        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            'id' => $workshop->getId(),
            'name' => $workshop->getName(), 
            'description' => $workshop->getDescription()
        ]);
    }
}