<?php
session_start();

require_once __DIR__ . '/../controllers/ModController.php';
require_once __DIR__ . '/../patterns/CardFactory.php';

$controller = new ModController();

// Read filters from query string
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort   = isset($_GET['sort']) ? $_GET['sort'] : 'recent';

$result = $controller->getFiltered($search, $sort);

$html = '';

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $title = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
        $description = nl2br(htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8'));
        $cost = htmlspecialchars($row['cost'], ENT_QUOTES, 'UTF-8');
        $imagePath = !empty($row['image_path']) ? $row['image_path'] : null;

        $html .= "<div class='mod-card-wrapper'>";
        $html .= CardFactory::createCard($title, $description, $cost, $imagePath);

        // If logged-in user owns this mod, show Edit/Delete buttons
        if (isset($_SESSION['user']) && $_SESSION['user']['id'] == $row['user_id']) {
            $id = (int)$row['id'];

            $html .= "
                <div class='mod-card-actions'>
                    <a class='btn btn-small' href='edit_mod.html?id={$id}'>Edit</a>
                    <a class='btn btn-small btn-danger'
                       href='php/routes/delete_mod.php?id={$id}'
                       onclick=\"return confirm('Delete this modification?');\">
                        Delete
                    </a>
                </div>
            ";
        }

        $html .= "</div>";
    }
} else {
    $html = "<p>No modifications found. Try adjusting your search or filters.</p>";
}

echo $html;