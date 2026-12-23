<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

if (!tm_is_post()) {
    tm_redirect('../login.php');
}

tm_require_csrf();

$username = tm_post('username');
$password = (string)($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    tm_flash('error', 'Veuillez renseigner le nom d\'utilisateur et le mot de passe.');
    tm_redirect('../login.php');
}

if (!tm_admin_table_ready()) {
    tm_flash('error', 'Base de données non prête. Importez le fichier database/backend_schema.sql dans phpMyAdmin.');
    tm_redirect('../login.php');
}

if (!tm_admin_login($username, $password)) {
    tm_flash('error', 'Identifiants incorrects.');
    tm_redirect('../login.php');
}

tm_flash('success', 'Connexion réussie. Bienvenue !');
tm_redirect('../index.php');
