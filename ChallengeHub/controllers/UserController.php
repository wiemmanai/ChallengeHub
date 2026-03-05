<?php
require_once __DIR__ . '/../models/User.php';

class UserController
{

    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // Afficher le formulaire d'inscription
    public function registerForm()
    {
        $csrf_token = $_SESSION['csrf_token'];
        require __DIR__ . '/../views/auth/register.php';
    }

    // Traiter l'inscription
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=register');
            exit;
        }

        // Vérification CSRF
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Erreur CSRF détectée.');
        }

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $errors = [];

        // Validation
        if (empty($username) || strlen($username) < 3) {
            $errors[] = "Le nom d'utilisateur doit contenir au moins 3 caractères.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "L'adresse email n'est pas valide.";
        }
        if (strlen($password) < 6) {
            $errors[] = "Le mot de passe doit contenir au moins 6 caractères.";
        }
        if ($password !== $confirm) {
            $errors[] = "Les mots de passe ne correspondent pas.";
        }
        if ($this->userModel->findByEmail($email)) {
            $errors[] = "Cet email est déjà utilisé.";
        }
        if ($this->userModel->findByUsername($username)) {
            $errors[] = "Ce nom d'utilisateur est déjà pris.";
        }

        if (!empty($errors)) {
            $csrf_token = $_SESSION['csrf_token'];
            require __DIR__ . '/../views/auth/register.php';
            return;
        }

        $this->userModel->register($username, $email, $password);
        $_SESSION['success'] = "Inscription réussie ! Connectez-vous.";
        header('Location: index.php?action=login');
        exit;
    }

    // Afficher le formulaire de connexion
    public function loginForm()
    {
        $csrf_token = $_SESSION['csrf_token'];
        require __DIR__ . '/../views/auth/login.php';
    }

    // Traiter la connexion
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=login');
            exit;
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Erreur CSRF détectée.');
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $errors = [];

        if (empty($email) || empty($password)) {
            $errors[] = "Veuillez remplir tous les champs.";
        }

        $user = $this->userModel->login($email, $password);
        if (!$user) {
            $errors[] = "Email ou mot de passe incorrect.";
        }

        if (!empty($errors)) {
            $csrf_token = $_SESSION['csrf_token'];
            require __DIR__ . '/../views/auth/login.php';
            return;
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'] ?? 'user';
        $_SESSION['success'] = "Bienvenue, " . htmlspecialchars($user['username']) . " !";
        header('Location: index.php?action=challenges');
        exit;
    }

    // Déconnexion
    public function logout()
    {
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }

    // Afficher le profil
    public function profile()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $user = $this->userModel->findById($_SESSION['user_id']);
        $csrf_token = $_SESSION['csrf_token'];
        require __DIR__ . '/../views/user/profile.php';
    }

    // Mettre à jour le profil
    public function updateProfile()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=profile');
            exit;
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Erreur CSRF détectée.');
        }

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $errors = [];
        $profile_image = null;

        if (empty($username) || strlen($username) < 3) {
            $errors[] = "Le nom d'utilisateur doit contenir au moins 3 caractères.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "L'adresse email n'est pas valide.";
        }

        // Vérifier unicité email
        $existingUser = $this->userModel->findByEmail($email);
        if ($existingUser && $existingUser['id'] != $_SESSION['user_id']) {
            $errors[] = "Cet email est déjà utilisé.";
        }

        // Upload image de profil
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['profile_image']['type'], $allowed)) {
                $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
                $filename = 'profile_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
                $destination = __DIR__ . '/../public/images/uploads/' . $filename;
                move_uploaded_file($_FILES['profile_image']['tmp_name'], $destination);
                $profile_image = $filename;
            }
            else {
                $errors[] = "Format d'image non supporté (JPG, PNG, GIF uniquement).";
            }
        }

        if (!empty($errors)) {
            $user = $this->userModel->findById($_SESSION['user_id']);
            $csrf_token = $_SESSION['csrf_token'];
            require __DIR__ . '/../views/user/profile.php';
            return;
        }

        $this->userModel->update($_SESSION['user_id'], $username, $email, $profile_image);
        $_SESSION['username'] = $username;
        $_SESSION['success'] = "Profil mis à jour avec succès.";
        header('Location: index.php?action=profile');
        exit;
    }

    // Changer le mot de passe
    public function changePassword()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=profile');
            exit;
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Erreur CSRF détectée.');
        }

        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_new_password = $_POST['confirm_new_password'] ?? '';
        $errors = [];

        $user = $this->userModel->findById($_SESSION['user_id']);

        if (!password_verify($current_password, $user['password'])) {
            $errors[] = "Le mot de passe actuel est incorrect.";
        }

        if (strlen($new_password) < 6) {
            $errors[] = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
        }

        if ($new_password !== $confirm_new_password) {
            $errors[] = "Les nouveaux mots de passe ne correspondent pas.";
        }

        if (!empty($errors)) {
            $csrf_token = $_SESSION['csrf_token'];
            require __DIR__ . '/../views/user/profile.php';
            return;
        }

        $this->userModel->updatePassword($_SESSION['user_id'], $new_password);
        $_SESSION['success'] = "Mot de passe modifié avec succès.";
        header('Location: index.php?action=profile');
        exit;
    }

    // Supprimer le compte
    public function deleteAccount()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=profile');
            exit;
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die('Erreur CSRF détectée.');
        }

        $this->userModel->delete($_SESSION['user_id']);
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
}
