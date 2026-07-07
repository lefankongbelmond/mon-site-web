<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

auth_require_role([ROLE_SUPER_ADMIN]);
$pdo = getDB();
$id = (int) get('id');
$user = ['id' => 0, 'name' => '', 'username' => '', 'email' => '', 'role' => 'editor', 'status' => 'active'];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);
    if ($found = $stmt->fetch()) $user = $found;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $name = post('name');
    $username = post('username');
    $email = post('email');
    $role = in_array(post('role'), ['super_admin', 'editor', 'moderator'], true) ? post('role') : 'editor';
    $status = post('status') === 'inactive' ? 'inactive' : 'active';
    $password = post('password');

    if ($name === '' || $username === '') $errors[] = "Le nom et l'identifiant sont obligatoires.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Adresse e-mail invalide.";
    if (!$id && $password === '') $errors[] = "Le mot de passe est obligatoire pour un nouvel utilisateur.";
    if ($password !== '' && strlen($password) < 8) $errors[] = "Le mot de passe doit contenir au moins 8 caractères.";

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE (username = :username OR email = :email) AND id != :id');
        $check->execute(['username' => $username, 'email' => $email, 'id' => $id]);
        if ($check->fetch()) {
            $errors[] = "Cet identifiant ou cette adresse e-mail est déjà utilisé.";
        }
    }

    if (!$errors) {
        if ($id) {
            if ($password !== '') {
                $stmt = $pdo->prepare('UPDATE users SET name=:name, username=:username, email=:email, role=:role, status=:status, password_hash=:hash WHERE id=:id');
                $stmt->execute(['name' => $name, 'username' => $username, 'email' => $email, 'role' => $role, 'status' => $status, 'hash' => password_hash($password, PASSWORD_DEFAULT), 'id' => $id]);
            } else {
                $stmt = $pdo->prepare('UPDATE users SET name=:name, username=:username, email=:email, role=:role, status=:status WHERE id=:id');
                $stmt->execute(['name' => $name, 'username' => $username, 'email' => $email, 'role' => $role, 'status' => $status, 'id' => $id]);
            }
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (name, username, email, password_hash, role, status) VALUES (:name, :username, :email, :hash, :role, :status)');
            $stmt->execute(['name' => $name, 'username' => $username, 'email' => $email, 'hash' => password_hash($password, PASSWORD_DEFAULT), 'role' => $role, 'status' => $status]);
        }
        set_flash('success', 'Utilisateur enregistré avec succès.');
        redirect('users.php');
    }
}

$adminPageTitle = $id ? "Modifier l'utilisateur" : 'Nouvel utilisateur';
$activeAdminMenu = 'users';
require __DIR__ . '/includes/admin-header.php';
?>
<?php if ($errors): ?>
<div class="alert alert-error"><ul style="margin:0;padding-left:20px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="admin-panel" style="max-width:600px">
    <form method="POST" data-validate>
        <?= csrf_field() ?>
        <div class="form-row">
            <div class="form-group"><label for="name">Nom complet *</label><input class="form-control" type="text" id="name" name="name" required value="<?= e($user['name']) ?>"></div>
            <div class="form-group"><label for="username">Identifiant *</label><input class="form-control" type="text" id="username" name="username" required value="<?= e($user['username']) ?>"></div>
        </div>
        <div class="form-group"><label for="email">E-mail *</label><input class="form-control" type="email" id="email" name="email" required value="<?= e($user['email']) ?>"></div>
        <div class="form-row">
            <div class="form-group">
                <label for="role">Rôle</label>
                <select class="form-control" id="role" name="role">
                    <option value="super_admin" <?= $user['role'] === 'super_admin' ? 'selected' : '' ?>>Super Admin</option>
                    <option value="editor" <?= $user['role'] === 'editor' ? 'selected' : '' ?>>Éditeur</option>
                    <option value="moderator" <?= $user['role'] === 'moderator' ? 'selected' : '' ?>>Modérateur</option>
                </select>
            </div>
            <div class="form-group">
                <label for="status">Statut</label>
                <select class="form-control" id="status" name="status">
                    <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>Actif</option>
                    <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : '' ?>>Inactif</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="password">Mot de passe <?= $id ? '(laisser vide pour ne pas changer)' : '*' ?></label>
            <input class="form-control" type="password" id="password" name="password" minlength="8">
        </div>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
        <a href="users.php" class="btn btn-outline-dark">Annuler</a>
    </form>
</div>
<?php require __DIR__ . '/includes/admin-footer.php'; ?>
