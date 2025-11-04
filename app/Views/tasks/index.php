<?php
use function sanitize as e;
?>
<section class="card">
  <div class="card-header">
    <h1>Tasks</h1>
    <div class="actions">
      <?php if (can('edit')): ?>
        <a class="btn primary" href="task_new.php">New Task</a>
      <?php endif; ?>
      <a class="btn" href="export_table_pdf_wkhtml.php?<?= $baseQuery; ?>" target="_blank">Export PDF</a>
      <a class="btn" href="export_table_pdf.php?<?= $baseQuery; ?>" target="_blank">Export PDF W/O pictures</a>
      <a class="btn" href="export_csv.php?<?= $baseQuery; ?>" target="_blank">Export CSV</a>
    </div>
  </div>

  <form method="get" class="filters">
    <label>Search
      <input type="text" name="search" value="<?= e($filters['search']); ?>" placeholder="Title or description">
    </label>

    <label>Building
      <select name="building_id" data-room-source data-room-target="filter-room">
        <option value="">All</option>
        <?php foreach ($buildings as $building): ?>
          <option value="<?= $building['id']; ?>" <?= (string)$filters['building_id'] === (string)$building['id'] ? 'selected' : ''; ?>>
            <?= e($building['name']); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Room
      <select name="room_id" id="filter-room" data-room-placeholder="All">
        <option value="">All</option>
        <?php foreach ($rooms as $room): ?>
          <option value="<?= $room['id']; ?>" <?= (string)$filters['room_id'] === (string)$room['id'] ? 'selected' : ''; ?>>
            <?= e($room['room_number'] . ($room['label'] ? ' - ' . $room['label'] : '')); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Priority
      <select name="priority">
        <option value="">Any priority</option>
        <?php foreach ($allPriorities as $priority): ?>
          <option value="<?= $priority; ?>" <?= (($filters['priority'] ?? '') === $priority) ? 'selected' : ''; ?>>
            <?= e(priority_label($priority)); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Status
      <select name="status">
        <option value="">All</option>
        <?php foreach ($allStatuses as $status): ?>
          <option value="<?= $status; ?>" <?= ($filters['status'] === $status) ? 'selected' : ''; ?>>
            <?= e(status_label($status)); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Assigned To
      <input type="text" name="assigned_to" value="<?= e($filters['assigned_to']); ?>">
    </label>

    <label>Created From
      <input type="date" name="created_from" value="<?= e($filters['created_from']); ?>">
    </label>

    <label>Created To
      <input type="date" name="created_to" value="<?= e($filters['created_to']); ?>">
    </label>

    <label>Due From
      <input type="date" name="due_from" value="<?= e($filters['due_from']); ?>">
    </label>

    <label>Due To
      <input type="date" name="due_to" value="<?= e($filters['due_to']); ?>">
    </label>

    <label>Has Photos
      <select name="has_photos">
        <option value="">Any</option>
        <option value="1" <?= $filters['has_photos'] === '1' ? 'selected' : ''; ?>>Yes</option>
        <option value="0" <?= $filters['has_photos'] === '0' ? 'selected' : ''; ?>>No</option>
      </select>
    </label>

    <div class="filter-actions">
      <button class="btn primary" type="submit">Apply</button>
      <a class="btn secondary" href="tasks.php">Reset</a>
    </div>
  </form>
</section>

<section class="card">
  <form id="taskListForm" method="get" action="export_pdf.php" target="_blank">
    <input type="hidden" name="selected" id="selectedTasks" value="">

    <table class="table table-excel compact-rows table--cards">
      <thead>
        <tr>
          <th class="col-check">
            <input type="checkbox" id="toggle-all">
          </th>
          <th class="col-id">
            <a href="?<?= http_build_query(array_merge($query, ['sort' => 'id', 'direction' => $direction === 'ASC' ? 'DESC' : 'ASC'])); ?>">
              ID
            </a>
          </th>
          <th class="col-building">Building</th>
          <th class="col-room">
            <a href="?<?= http_build_query(array_merge($query, ['sort' => 'room', 'direction' => $direction === 'ASC' ? 'DESC' : 'ASC'])); ?>">
              Room
            </a>
          </th>
          <th class="col-title">Title</th>
          <th class="col-priority">
            <a href="?<?= http_build_query(array_merge($query, ['sort' => 'priority', 'direction' => $direction === 'ASC' ? 'DESC' : 'ASC'])); ?>">
              Priority
            </a>
          </th>
          <th class="col-status">
            <a href="?<?= http_build_query(array_merge($query, ['sort' => 'status', 'direction' => $direction === 'ASC' ? 'DESC' : 'ASC'])); ?>">
              Status
            </a>
          </th>
          <th class="col-assigned">Assigned</th>
          <th class="col-due">
            <a href="?<?= http_build_query(array_merge($query, ['sort' => 'due_date', 'direction' => $direction === 'ASC' ? 'DESC' : 'ASC'])); ?>">
              Due
            </a>
          </th>
          <th class="col-created">
            <a href="?<?= http_build_query(array_merge($query, ['sort' => 'created_at', 'direction' => $direction === 'ASC' ? 'DESC' : 'ASC'])); ?>">
              Created
            </a>
          </th>
          <th class="col-photos">Photos</th>
          <th class="col-actions">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($tasks as $task): ?>
          <tr data-task-id="<?= $task['id']; ?>">
            <td class="col-check">
              <input type="checkbox" name="task[]" value="<?= $task['id']; ?>" data-task-check>
            </td>
            <td class="col-id">
              <a href="task_view.php?id=<?= $task['id']; ?>">#<?= $task['id']; ?></a>
            </td>
            <td class="col-building"><?= e($task['building_name']); ?></td>
            <td class="col-room">
              <?= e($task['room_number']); ?>
              <?php if ($task['room_label']): ?>
                <small class="muted"><?= e($task['room_label']); ?></small>
              <?php endif; ?>
            </td>
            <td class="col-title">
              <strong><?= e($task['title']); ?></strong>
              <?php if ($task['description']): ?>
                <div class="muted small"><?= nl2br(e($task['description'])); ?></div>
              <?php endif; ?>
            </td>
            <td class="col-priority"><span class="badge priority-<?= e($task['priority']); ?>"><?= e(priority_label($task['priority'])); ?></span></td>
            <td class="col-status"><span class="badge status-<?= e($task['status']); ?>"><?= e(status_label($task['status'])); ?></span></td>
            <td class="col-assigned"><?= e($task['assigned_to'] ?? '—'); ?></td>
            <td class="col-due">
              <?php if ($task['due_date']): ?>
                <time datetime="<?= e($task['due_date']); ?>"><?= e(date('Y-m-d', strtotime($task['due_date']))); ?></time>
              <?php else: ?>
                <span class="muted">—</span>
              <?php endif; ?>
            </td>
            <td class="col-created">
              <time datetime="<?= e($task['created_at']); ?>"><?= e(date('Y-m-d', strtotime($task['created_at']))); ?></time>
            </td>
            <td class="col-photos">
              <span class="badge badge-light"><?= count($photos[$task['id']] ?? []); ?></span>
            </td>
            <td class="col-actions">
              <div class="actions">
                <a class="btn small" href="task_view.php?id=<?= $task['id']; ?>">View</a>
                <?php if (can('edit')): ?>
                  <a class="btn small" href="task_edit.php?id=<?= $task['id']; ?>">Edit</a>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </form>

  <footer class="table-footer">
    <div class="table-meta">
      <span><?= $total; ?> tasks</span>
      <span>Page <?= $page; ?> of <?= max(1, $pages); ?></span>
    </div>
    <nav class="pagination">
      <?php for ($p = 1; $p <= max(1, $pages); $p++): ?>
        <a class="pagination__link<?= $p === $page ? ' is-active' : ''; ?>" href="?<?= http_build_query(array_merge($query, ['page' => $p])); ?>">
          <?= $p; ?>
        </a>
      <?php endfor; ?>
    </nav>
  </footer>
</section>

<?php if (can('edit')): ?>
<section class="card">
  <h2>Quick Update</h2>
  <form id="quickUpdateForm" method="post" action="task_quick_update.php" data-quick-update>
    <input type="hidden" name="<?= e($csrfName); ?>" value="<?= e($csrfToken); ?>">
    <input type="hidden" name="selected" value="" data-selected-input>
    <div class="grid three">
      <label>Assign To
        <input type="text" name="assigned_to" placeholder="Assignee">
      </label>
      <label>Status
        <select name="status">
          <option value="">Keep</option>
          <?php foreach ($allStatuses as $status): ?>
            <option value="<?= $status; ?>"><?= e(status_label($status)); ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Priority
        <select name="priority">
          <option value="">Keep</option>
          <?php foreach ($allPriorities as $priority): ?>
            <option value="<?= $priority; ?>"><?= e(priority_label($priority)); ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Due Date
        <input type="date" name="due_date">
      </label>
    </div>
    <div class="actions">
      <button class="btn primary" type="submit">Apply to Selected</button>
      <span class="muted" data-selected-counter>No tasks selected.</span>
    </div>
  </form>
</section>
<?php endif; ?>
