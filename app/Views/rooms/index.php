<?php
use function sanitize as e;
?>
<section class="card">
    <h1>Buildings</h1>
    <form method="post" class="grid two">
        <label>New Building
            <input type="text" name="name" required placeholder="Building name">
            <?php if (!empty($errors['building'])): ?><span class="error"><?= e($errors['building']); ?></span><?php endif; ?>
        </label>
        <div class="card-footer">
            <input type="hidden" name="<?= e(CSRF_TOKEN_NAME); ?>" value="<?= e(csrf_token()); ?>">
            <button class="btn primary" type="submit" name="add_building" value="1">Add Building</button>
        </div>
    </form>
</section>

<section class="card">
    <h2>Rooms</h2>
    <form method="post" class="grid two">
        <label>Building
            <select name="building_id" required>
                <option value="">Select building</option>
                <?php foreach ($buildings as $building): ?>
                    <option value="<?= $building['id']; ?>"><?= e($building['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Room Number
            <input type="text" name="room_number" required>
        </label>
        <label>Label (optional)
            <input type="text" name="label">
        </label>
        <div class="card-footer">
            <input type="hidden" name="<?= e(CSRF_TOKEN_NAME); ?>" value="<?= e(csrf_token()); ?>">
            <button class="btn primary" type="submit" name="add_room" value="1">Add Room</button>
        </div>
        <?php if (!empty($errors['room'])): ?><span class="error"><?= e($errors['room']); ?></span><?php endif; ?>
    </form>
</section>

<section class="card">
    <h2>Buildings &amp; Rooms</h2>
    <?php foreach ($buildings as $building): ?>
        <details class="card sub-card building-collapsible">
            <summary class="card-header building-summary">
                <h3><?= e($building['name']); ?></h3>
                <div class="actions">
                    <form method="post" onsubmit="return confirm('Delete building and its rooms?');">
                        <input type="hidden" name="<?= e(CSRF_TOKEN_NAME); ?>" value="<?= e(csrf_token()); ?>">
                        <button class="btn danger" type="submit" name="delete_building" value="<?= $building['id']; ?>">Delete Building</button>
                    </form>
                </div>
            </summary>

            <?php if (!empty($roomsByBuilding[$building['id']])): ?>
                <div class="building-content">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Room</th>
                                <th>Label</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($roomsByBuilding[$building['id']] as $room): ?>
                                <tr>
                                    <td><?= e($room['room_number']); ?></td>
                                    <td><?= e($room['label'] ?? ''); ?></td>
                                    <td>
                                        <a class="btn small" href="tasks.php?building_id=<?= $building['id']; ?>&room_id=<?= $room['id']; ?>">View Tasks</a>
                                        <a class="btn small" href="export_room_pdf.php?room_id=<?= $room['id']; ?>" target="_blank">Export PDF</a>
                                        <form method="post" style="display:inline" onsubmit="return confirm('Delete room?');">
                                            <input type="hidden" name="<?= e(CSRF_TOKEN_NAME); ?>" value="<?= e(csrf_token()); ?>">
                                            <button class="btn small danger" type="submit" name="delete_room" value="<?= $room['id']; ?>">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="building-content">
                    <p class="muted">No rooms yet.</p>
                </div>
            <?php endif; ?>
        </details>
    <?php endforeach; ?>
</section>

<script>
document.addEventListener('click', function (e) {
  const summary = e.target.closest('summary.building-summary');
  if (!summary) return;
  if (e.target.closest('.actions')) {
    e.preventDefault();
    e.stopPropagation();
  }
});
</script>
