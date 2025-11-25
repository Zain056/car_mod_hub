<?php
require_once __DIR__ . "/../db/Database.php";

class Modification {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function addModification($user_id, $title, $description, $cost, $imagePath = null) {
        $stmt = $this->conn->prepare("
            INSERT INTO modifications (user_id, title, description, cost, image_path)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("issss", $user_id, $title, $description, $cost, $imagePath);

        return $stmt->execute();
    }

    public function getAll() {
        $result = $this->conn->query("SELECT * FROM modifications ORDER BY created_at DESC");
        return $result;
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM modifications WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $title, $description, $cost) {
        // For simplicity, we do NOT change the image on update here
        $stmt = $this->conn->prepare("
            UPDATE modifications 
            SET title=?, description=?, cost=? 
            WHERE id=?
        ");

        $stmt->bind_param("sssi", $title, $description, $cost, $id);

        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM modifications WHERE id=?");
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    /**
     * Get modifications with optional search and sort.
     *
     * @param string $searchTerm Title prefix to search (e.g. "c" -> titles starting with "c")
     * @param string $sort       'recent' | 'price_asc' | 'price_desc'
     * @return mysqli_result
     */
    public function getFiltered($searchTerm = '', $sort = 'recent') {
        $searchTerm = trim($searchTerm);
        $allowedSorts = ['recent', 'price_asc', 'price_desc'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'recent';
        }

        $where = '';
        if ($searchTerm !== '') {
            // Titles starting with searchTerm
            $where = " WHERE title LIKE ?";
        }

        // Sort
        $orderBy = " ORDER BY created_at DESC"; // default: newest first
        if ($sort === 'price_asc') {
            $orderBy = " ORDER BY CAST(cost AS DECIMAL(10,2)) ASC";
        } elseif ($sort === 'price_desc') {
            $orderBy = " ORDER BY CAST(cost AS DECIMAL(10,2)) DESC";
        }

        $sql = "SELECT * FROM modifications" . $where . $orderBy;

        if ($searchTerm !== '') {
            $stmt = $this->conn->prepare($sql);
            $like = $searchTerm . '%'; // prefix search
            $stmt->bind_param('s', $like);
            $stmt->execute();
            return $stmt->get_result();
        } else {
            return $this->conn->query($sql);
        }
    }
}
?>