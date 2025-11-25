<?php
require_once __DIR__ . '/../models/Modification.php';

class ModController {

    public function add($userId, $title, $description, $cost, $imagePath = null) {
        $mod = new Modification();
        return $mod->addModification($userId, $title, $description, $cost, $imagePath);
    }

    public function getAll() {
        $mod = new Modification();
        return $mod->getAll();
    }

    public function getById($id) {
        $mod = new Modification();
        return $mod->getById($id);
    }

    public function update($id, $title, $description, $cost) {
        $mod = new Modification();
        return $mod->update($id, $title, $description, $cost);
    }

    public function delete($id) {
        $mod = new Modification();
        return $mod->delete($id);
    }

    // Filtered list with search & sort
    public function getFiltered($search = '', $sort = 'recent') {
        $mod = new Modification();
        return $mod->getFiltered($search, $sort);
    }
}
?>