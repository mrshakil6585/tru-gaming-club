<?php
// event cards - expects $events (mysqli result)
// kept in its own file so the AJAX search (search.php) can send back the same cards
?>
<?php if ($events->num_rows === 0): ?>
    <div class="col-12">
        <div class="card shadow-soft">
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-search display-6 d-block mb-2"></i>
                No events match your search.
            </div>
        </div>
    </div>
<?php endif; ?>

<?php while ($ev = $events->fetch_assoc()):
    $time    = strtotime($ev['event_date']);
    $is_past = $time < time();
    $spots   = $ev['max_players'] - $ev['registered'];
    $is_full = $spots <= 0;
    $percent = round($ev['registered'] / max(1, $ev['max_players']) * 100);

    // progress bar colour: teal, orange when nearly full, red when full
    $bar = $is_full ? 'bg-danger' : ($percent >= 75 ? 'bg-warning' : 'bg-tru');

    if ($is_past) {
        $spots_text = 'Finished';
    } elseif ($is_full) {
        $spots_text = 'Full';
    } elseif ($spots == 1) {
        $spots_text = '1 spot left';
    } else {
        $spots_text = $spots . ' spots left';
    }
?>
    <div class="col-md-6 col-xl-4">
        <div class="card event-card shadow-soft h-100 <?= $is_past ? 'event-past' : '' ?>">
            <div class="card-body d-flex gap-3">
                <div class="date-tile">
                    <span class="month"><?= date('M', $time) ?></span>
                    <span class="day"><?= date('j', $time) ?></span>
                </div>

                <div class="min-w-0">
                    <a href="view.php?id=<?= (int) $ev['event_id'] ?>" class="event-title"><?= e($ev['event_name']) ?></a>
                    <div class="mt-1">
                        <span class="badge game-badge"><i class="bi bi-joystick me-1"></i><?= e($ev['game_title']) ?></span>
                        <?php if ($ev['is_mine']): ?>
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Registered</span>
                        <?php endif; ?>
                        <?php if ($is_past): ?>
                            <span class="badge bg-secondary">Past</span>
                        <?php endif; ?>
                    </div>
                    <div class="text-muted small mt-2"><i class="bi bi-clock me-1"></i><?= date('D, M j, Y · g:i A', $time) ?></div>
                    <div class="text-muted small"><i class="bi bi-geo-alt me-1"></i><?= e($ev['location']) ?></div>
                </div>
            </div>

            <div class="card-footer bg-transparent border-0 pt-0 pb-3">
                <!-- how full the event is -->
                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted"><?= (int) $ev['registered'] ?> / <?= (int) $ev['max_players'] ?> players</span>
                    <span class="fw-semibold <?= $is_full && !$is_past ? 'text-danger' : '' ?>"><?= $spots_text ?></span>
                </div>
                <div class="progress mb-3" style="height: 6px;">
                    <div class="progress-bar <?= $bar ?>" style="width: <?= $percent ?>%"></div>
                </div>

                <!-- buttons -->
                <div class="d-flex flex-wrap gap-2">
                    <?php if (!$is_past && !empty($_SESSION['member_id'])): ?>
                        <?php if ($ev['is_mine']): ?>
                            <form method="post" action="unregister.php" class="flex-grow-1">
                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                <input type="hidden" name="event_id" value="<?= (int) $ev['event_id'] ?>">
                                <button class="btn btn-sm btn-outline-danger w-100"><i class="bi bi-x-circle me-1"></i>Cancel registration</button>
                            </form>
                        <?php elseif ($is_full): ?>
                            <button class="btn btn-sm btn-secondary flex-grow-1" disabled><i class="bi bi-slash-circle me-1"></i>Event full</button>
                        <?php else: ?>
                            <form method="post" action="register.php" class="flex-grow-1">
                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                <input type="hidden" name="event_id" value="<?= (int) $ev['event_id'] ?>">
                                <button class="btn btn-sm btn-tru w-100"><i class="bi bi-plus-circle me-1"></i>Register</button>
                            </form>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="view.php?id=<?= (int) $ev['event_id'] ?>" class="btn btn-sm btn-outline-secondary flex-grow-1">View details</a>
                    <?php endif; ?>

                    <?php if (is_admin()): ?>
                        <a href="edit.php?id=<?= (int) $ev['event_id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit event">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="post" action="delete.php"
                              onsubmit="return confirm('Delete this event and all its registrations?');">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= (int) $ev['event_id'] ?>">
                            <button class="btn btn-sm btn-outline-danger" title="Delete event"><i class="bi bi-trash"></i></button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endwhile; ?>