<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {

    public function signup($name, $email, $password) {
        $user = new User();
        return $user->register($name, $email, $password);
    }

    public function login($email, $password) {
        $user = new User();
        return $user->login($email, $password);
    }
}
?>
