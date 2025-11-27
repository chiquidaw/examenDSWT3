<?php
namespace Jsalas\Workshop\Models;

class Reservation {
    public function __construct(
        private int $user_id,
        private int $workshop_id,
        private int $persons
    ) {}

    public function getUserId() { return $this->user_id; }
    public function getWorkshopId() { return $this->workshop_id; }
    public function getPersons() { return $this->persons; }
   
    public function setUserId(int $user_id) { $this->user_id = $user_id; }
    public function setWorkshopId(int $workshop_id) { $this->workshop_id = $workshop_id; }
    public function setPersons(int $persons) { $this->persons = $persons; }
}