<?php
require_once __DIR__ . '/../models/Modification.php';
require_once __DIR__ . '/../models/User.php';

class AdminController {

    public function getStats() {
        $db = Database::getInstance()->getConnection();

        $stats = [
            "total_users" => $db->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc()['count'],
            "total_mods" => $db->query("SELECT COUNT(*) AS count FROM modifications")->fetch_assoc()['count']
        ];

        return $stats;
    }
}
?>
