<?php
class CardFactory {

    public static function createCard($title, $description, $cost, $imagePath = null) {
        $imageHtml = '';

        if ($imagePath) {
            // Escape URL and alt text
            $safePath = htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8');
            $safeAlt  = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');

            $imageHtml = "
                <img src='{$safePath}' alt='{$safeAlt}' class='mod-image'>
            ";
        }

        return "
            <div class='mod-card'>
                {$imageHtml}
                <h3>{$title}</h3>
                <p>{$description}</p>
                <span class='cost'>Estimated Cost: \${$cost}</span>
            </div>
        ";
    }
}
?>