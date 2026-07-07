<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

auth_require_role([ROLE_SUPER_ADMIN, ROLE_EDITOR]);
$pdo = getDB();

$fields = [
    'site_name' => 'Nom du site',
    'site_tagline' => 'Slogan / description',
    'contact_email' => 'E-mail de contact',
    'contact_phone' => 'Téléphone de contact',
    'facebook_url' => 'URL Facebook',
    'linkedin_url' => 'URL LinkedIn',
    'instagram_url' => 'URL Instagram',
    'youtube_url' => 'URL YouTube',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value) ON DUPLICATE KEY UPDATE setting_value = :value2');
    foreach (array_keys($fields) as $key) {
        $value = post($key);
        $stmt->execute(['key' => $key, 'value' => $value, 'value2' => $value]);
    }
    set_flash('success', 'Paramètres mis à jour avec succès.');
    redirect('settings.php');
}

$rows = $pdo->query('SELECT setting_key, setting_value FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);

$adminPageTitle = 'Paramètres du site';
$activeAdminMenu = 'settings';
require __DIR__ . '/includes/admin-header.php';
?>
<div class="admin-panel" style="max-width:640px">
    <form method="POST" data-validate>
        <?= csrf_field() ?>
        <?php foreach ($fields as $key => $label): ?>
        <div class="form-group">
            <label for="<?= e($key) ?>"><?= e($label) ?></label>
            <input class="form-control" type="text" id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e($rows[$key] ?? '') ?>">
        </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Enregistrer les paramètres</button>
    </form>
</div>
<?php require __DIR__ . '/includes/admin-footer.php'; ?>
