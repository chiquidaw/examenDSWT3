<?php
namespace Jsalas\Workshop\Models;

class Workshop {
    public function __construct(
        private ?int $id,
        private string $name,
        private string $description,
    ) {}

    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getDescription() { return $this->description; }
   
    public function setId(int $id) { $this->id = $id; }
    public function setName(string $name) { $this->name = $name; }
    public function setDescription(string $description) { $this->description = $description; }
}