<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
auth_require();
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/mailer.php';

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_id'])) {
    csrf_require();
    $id = (int) $_POST['reply_id'];
    $replyMessage = post('reply_message');

    $stmt = $pdo->prepare('SELECT * FROM contacts WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $contact = $stmt->fetch();

    if ($contact && $replyMessage !== '') {
        $body = "<p>Bonjour " . e($contact['name']) . ",</p><p>" . nl2br(e($replyMessage)) . "</p><p>Cordialement,<br>L'équipe ARAILD</p>";
        send_mail($contact['email'], 'Réponse à votre message — ARAILD', $body);
        $pdo->prepare("UPDATE contacts SET status='replied', admin_reply=:reply WHERE id=:id")->execute(['reply' => $replyMessage, 'id' => $id]);
        set_flash('success', 'Réponse envoyée avec succès.');
    }
    redirect('contacts.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read_id'])) {
    csrf_require();
    $pdo->prepare("UPDATE contacts SET status='read' WHERE id=:id AND status='new'")->execute(['id' => (int) $_POST['mark_read_id']]);
    redirect('contacts.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    csrf_require();
    $pdo->prepare('DELETE FROM contacts WHERE id = :id')->execute(['id' => (int) $_POST['delete_id']]);
    set_flash('success', 'Message supprimé.');
    redirect('contacts.php');
}

$contacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();

$adminPageTitle = 'Messages de contact';
$activeAdminMenu = 'contacts';
require __DIR__ . '/includes/admin-header.php';
?>
<div class="admin-panel">
    <div class="admin-panel-header"><h2><?= count($contacts) ?> message(s)</h2></div>
    <?php if ($contacts): foreach ($contacts as $c): ?>
    <div class="card" style="margin-bottom:16px">
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px">
            <div>
                <strong><?= e($c['name']) ?></strong> — <a href="mailto:<?= e($c['email']) ?>"><?= e($c['email']) ?></a>
                <?php if ($c['phone']): ?> — <?= e($c['phone']) ?><?php endif; ?>
                <p style="margin:6px 0 0;font-size:.85rem;color:var(--gray-400)"><?= e(format_date_fr($c['created_at'])) ?> <?php if ($c['subject']): ?>· Sujet : <?= e($c['subject']) ?><?php endif; ?></p>
            </div>
            <span class="status-pill status-<?= e($c['status']) ?>"><?= e(['new' => 'Nouveau', 'read' => 'Lu', 'replied' => 'Répondu'][$c['status']] ?? $c['status']) ?></span>
        </div>
        <p style="margin:14px 0;color:var(--gray-800)"><?= nl2br(e($c['message'])) ?></p>
        <?php if ($c['admin_reply']): ?>
        <div style="background:var(--green-light);padding:14px 18px;border-radius:var(--radius-sm);margin-bottom:14px">
            <strong style="font-size:.85rem;color:var(--green-dark)">Votre réponse :</strong>
            <p style="margin:6px 0 0;color:var(--gray-800)"><?= nl2br(e($c['admin_reply'])) ?></p>
        </div>
        <?php endif; ?>
        <details>
            <summary style="cursor:pointer;font-weight:600;font-size:.9rem;color:var(--green)">Répondre par e-mail</summary>
            <form method="POST" style="margin-top:14px">
                <?= csrf_field() ?>
                <input type="hidden" name="reply_id" value="<?= (int) $c['id'] ?>">
                <textarea class="form-control" name="reply_message" required placeholder="Votre réponse..."></textarea>
                <button type="submit" class="btn btn-primary btn-sm" style="margin-top:10px"><i class="fa-solid fa-paper-plane"></i> Envoyer la réponse</button>
            </form>
        </details>
        <div class="table-actions" style="margin-top:14px">
            <?php if ($c['status'] === 'new'): ?>
            <form method="POST"><?= csrf_field() ?><input type="hidden" name="mark_read_id" value="<?= (int) $c['id'] ?>"><button type="submit" title="Marquer comme lu"><i class="fa-solid fa-envelope-open"></i></button></form>
            <?php endif; ?>
            <form method="POST"><?= csrf_field() ?><input type="hidden" name="delete_id" value="<?= (int) $c['id'] ?>"><button type="submit" class="danger" data-confirm="Supprimer ce message ?" title="Supprimer"><i class="fa-solid fa-trash"></i></button></form>
        </div>
    </div>
    <?php endforeach; else: ?>
    <p style="text-align:center;color:var(--gray-400)">Aucun message pour le moment.</p>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/admin-footer.php'; ?>
