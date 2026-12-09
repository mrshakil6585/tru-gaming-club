<?php
// table rows for the event list - expects $events (mysqli result)
// kept in its own file so the AJAX search can send back the same rows
?>
<?php if ($events->num_rows === 0): ?>
    <tr><td colspan="6" class="text-center text-muted py-4">No events found.</td></tr>
<?php endif; ?>

<?php while ($ev = $events->fetch_assoc()):
    $is_past = strtotime($ev['event_date']) < time();
    $is_full = $ev['registered'] >= $ev['max_players'];
?>
    <tr class="<?= $is_past ? 'text-muted' : '' ?>">
        <td>
            <a href="view.php?id=<?= (int) $ev['event_id'] ?>" class="fw-semibold text-decoration-none"><?= e($ev['event_name']) ?></a>
            <?php if ($is_past): ?><span class="badge bg-secondary">Past</span><?php endif; ?>
            <?php if ($ev['is_mine']): ?><span class="badge bg-success">Registered</span><?php endif; ?>
        </td>
        <td><?= e($ev['game_title']) ?></td>
        <td class="text-nowrap"><?= date('M j, Y g:i A', strtotime($ev['event_date'])) ?></td>
        <td><?= e($ev['location']) ?></td>
        <td>
            <span class="<?= $is_full ? 'text-danger fw-semibold' : '' ?>">
                <?= (int) $ev['registered'] ?> / <?= (int) $ev['max_players'] ?>
            </span>
        </td>
        <td class="text-end text-nowrap">
            <?php if (!$is_past && !empty($_SESSION['member_id'])): ?>
                <?php if ($ev['is_mine']): ?>
                    <form method="post" action="unregister.php" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <input type="hidden" name="event_id" value="<?= (int) $ev['event_id'] ?>">
                        <button class="btn btn-sm btn-outline-warning">Cancel</button>
                    </form>
                <?php elseif ($is_full): ?>
                    <button class="btn btn-sm btn-secondary" disabled>Full</button>
                <?php else: ?>
                    <form method="post" action="register.php" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <input type="hidden" name="event_id" value="<?= (int) $ev['event_id'] ?>">
                        <button class="btn btn-sm btn-success">Register</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (is_admin()): ?>
                <a href="edit.php?id=<?= (int) $ev['event_id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                <form method="post" action="delete.php" class="d-inline"
                      onsubmit="return confirm('Delete this event and all its registrations?');">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="id" value="<?= (int) $ev['event_id'] ?>">
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            <?php endif; ?>
        </td>
    </tr>
<?php endwhile; ?>