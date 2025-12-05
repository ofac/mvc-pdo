<?php 
class Model {
    protected $db;
    
    public function __construct() {
        $this->db = Database::connect();
    }
    
    public function listPokemons() {
        $stmt = $this->db->query("SELECT * FROM pokemons");
        return $stmt->fetchAll();
    }
    
    public function showPokemon($id) {
        $stmt = $this->db->prepare("SELECT * FROM pokemons WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function addPokemon($name, $type) {
        $stmt = $this->db->prepare("INSERT INTO pokemons (name, type) VALUES (:name, :type)");
        return $stmt->execute([':name' => $name, ':type' => $type]);
    }
    
    public function updatePokemon($id, $name, $type) {
        $stmt = $this->db->prepare("UPDATE pokemons SET name = :name, type = :type WHERE id = :id");
        return $stmt->execute([':id' => $id, ':name' => $name, ':type' => $type]);
    }
    
    public function deletePokemon($id) {
        $stmt = $this->db->prepare("DELETE FROM pokemons WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}