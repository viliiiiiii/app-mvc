<?php
/** @var array<string, int> $counts */
/** @var array<int, array<string, mixed>> $priorityData */
$title = $title ?? 'Dashboard';
?>
<style>
:root{
  --ui-bg: #f7f9ff;
  --ui-card: #ffffff;
  --ui-line: #e8eef8;
  --ui-text: #0f172a;
  --ui-muted:#667085;
  --ui-primary:#335dff;
  --ui-primary-10:#ecf0ff;
  --ui-grad: linear-gradient(180deg,#ffffff 0%, #f7faff 100%);
}

.dash-wrap{ display:grid; gap:1rem; }
.kpi-grid{
  display:grid; gap:.8rem; grid-template-columns: 1fr 1fr;
}
@media (min-width:900px){ .kpi-grid{ grid-template-columns: repeat(4,1fr); } }

.kpi-card{
  position:relative; display:flex; flex-direction:column; gap:.35rem;
  padding:1rem; border-radius:16px; background:var(--ui-card);
  border:1px solid var(--ui-line);
  box-shadow: 0 1px 0 rgba(16,24,40,.04), 0 8px 20px rgba(2,6,23,.04);
  transition: transform .2s ease, box-shadow .2s ease;
  overflow:hidden;
}
.kpi-card:hover{ transform: translateY(-2px); box-shadow: 0 12px 24px rgba(2,6,23,.08); }
.kpi-card h2{ font-size:.95rem; font-weight:700; color:var(--ui-muted); letter-spacing:.01em; }
.kpi-number{ font-size:2rem; font-weight:800; color:var(--ui-text); line-height:1; }
.kpi-card::after{
  content:""; position:absolute; inset:-1px; border-radius:16px;
  padding:1px; background: conic-gradient(from 180deg, #8aa1ff, #69e3ff, #c6f6d5, #ffd479, #8aa1ff);
  -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  -webkit-mask-composite: xor; mask-composite: exclude; opacity:.18; pointer-events:none;
}

.chart-grid{ display:grid; gap:1rem; }
@media (min-width:960px){ .chart-grid{ grid-template-columns: 1fr 1fr; } }

.chart-card{
  background:var(--ui-card); border:1px solid var(--ui-line); border-radius:16px;
  padding:1rem; box-shadow: 0 1px 0 rgba(16,24,40,.04), 0 8px 20px rgba(2,6,23,.04);
}
.chart-head{ display:flex; align-items:center; justify-content:space-between; gap:.75rem; margin-bottom:.5rem; }
.chart-head h2{ font-size:1rem; font-weight:800; color:var(--ui-text); }
.chart-legend{ display:flex; flex-wrap:wrap; gap:.4rem; }
.legend-item{
  display:inline-flex; align-items:center; gap:.5rem; padding:.25rem .5rem; border-radius:999px; font-size:.8rem;
  border:1px solid var(--ui-line); background:#fff; cursor:pointer; user-select:none;
}
.legend-swatch{ width:.9rem; height:.9rem; border-radius:3px; display:inline-block; }

.chart-frame{
  position:relative; height: 300px;
}
@media (min-width:1200px){ .chart-frame{ height: 340px; } }
canvas.chart{ width:100%; height:100%; display:block; }

.chart-tooltip{
  position:fixed; z-index:9999; pointer-events:none; transform:translate(-50%, -115%);
  min-width: 120px; max-width: 280px;
  padding:.45rem .6rem; border-radius:10px; background:#111827; color:#fff; font-size:.8rem; line-height:1.25;
  box-shadow: 0 10px 25px rgba(0,0,0,.25);
  border:1px solid rgba(255,255,255,.08);
  opacity:0; transition:opacity .12s ease;
}
.chart-tooltip strong{ display:block; margin-bottom:.1rem; font-size:.82rem; }
.chart-tooltip.show{ opacity:1; }

.grid.two, .grid-2 { display:grid; gap:1rem; }
@media (min-width:900px){ .grid.two, .grid-2 { grid-template-columns: 1fr 1fr; } }

section.card{ background:var(--ui-grad); }
</style>

<section class="card">
  <h1>Dashboard</h1>
  <div class="kpi-grid">
    <a class="kpi-card" href="tasks.php?status=open">
      <h2>Open Tasks</h2>
      <p class="kpi-number"><?= number_format($counts['open'] ?? 0); ?></p>
    </a>
    <a class="kpi-card" href="tasks.php?status=done&created_from=<?= date('Y-m-d', strtotime('-30 days')); ?>">
      <h2>Done (30d)</h2>
      <p class="kpi-number"><?= number_format($counts['done30'] ?? 0); ?></p>
    </a>
    <a class="kpi-card" href="tasks.php?due_from=<?= date('Y-m-d'); ?>&due_to=<?= date('Y-m-d', strtotime('+7 days')); ?>">
      <h2>Due This Week</h2>
      <p class="kpi-number"><?= number_format($counts['dueWeek'] ?? 0); ?></p>
    </a>
    <a class="kpi-card" href="tasks.php?status=open&due_to=<?= date('Y-m-d', strtotime('-1 day')); ?>">
      <h2>Overdue</h2>
      <p class="kpi-number"><?= number_format($counts['overdue'] ?? 0); ?></p>
    </a>
  </div>
</section>

<div class="chart-grid">
  <section class="chart-card">
    <div class="chart-head">
      <h2>Tasks by Priority</h2>
      <div class="chart-legend" id="legend-priority"></div>
    </div>
    <div class="chart-frame">
      <canvas id="priorityChart" class="chart" data-kind="bar-v"
        data-chart='<?= json_encode($priorityData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>'></canvas>
    </div>
  </section>

  <section class="chart-card">
    <div class="chart-head">
      <h2>Tasks by Status</h2>
      <div class="chart-legend" id="legend-status"></div>
    </div>
    <div class="chart-frame">
      <canvas id="statusChart" class="chart" data-kind="donut"
        data-chart='<?= json_encode($statusData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>'></canvas>
    </div>
  </section>
</div>

<div class="chart-grid">
  <section class="chart-card">
    <div class="chart-head">
      <h2>Tasks by Assignee (Top 10)</h2>
      <div class="chart-legend" id="legend-assignee"></div>
    </div>
    <div class="chart-frame">
      <canvas id="assigneeChart" class="chart" data-kind="bar-h"
        data-chart='<?= json_encode($assigneeData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>'></canvas>
    </div>
  </section>

  <section class="chart-card">
    <div class="chart-head">
      <h2>Age of Open Tasks</h2>
      <div class="chart-legend" id="legend-age"></div>
    </div>
    <div class="chart-frame">
      <canvas id="ageChart" class="chart" data-kind="bar-v"
        data-chart='<?= json_encode($ageData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>'></canvas>
    </div>
  </section>
</div>

<div class="chart-grid">
  <section class="chart-card">
    <div class="chart-head">
      <h2>Tasks per Building</h2>
      <div class="chart-legend" id="legend-building"></div>
    </div>
    <div class="chart-frame">
      <canvas id="buildingChart" class="chart" data-kind="bar-h"
        data-chart='<?= json_encode($buildingData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>'></canvas>
    </div>
  </section>

  <section class="chart-card">
    <div class="chart-head">
      <h2>Tasks per Room (Top 10)</h2>
      <div class="chart-legend" id="legend-room"></div>
    </div>
    <div class="chart-frame">
      <canvas id="roomChart" class="chart" data-kind="bar-h"
        data-chart='<?= json_encode($roomData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>'></canvas>
    </div>
  </section>
</div>

<div id="chartTooltip" class="chart-tooltip" aria-hidden="true"></div>

<script>
(function(){
  const PALETTE = [
    '#335dff','#22d3ee','#fb7185','#4ade80','#f97316','#a855f7','#14b8a6','#facc15','#60a5fa','#f472b6'
  ];
  function parseDataset(canvas){
    try{ return JSON.parse(canvas.dataset.chart || '[]'); } catch(e){ return []; }
  }
  function drawChart(canvas){
    const ctx = canvas.getContext('2d');
    if(!ctx) return;
    const data = parseDataset(canvas);
    const labels = data.map(item => item.label ?? item.bucket ?? '');
    const values = data.map(item => Number(item.total ?? 0));
    const kind = canvas.dataset.kind || 'bar-v';
    ctx.clearRect(0,0,canvas.width,canvas.height);
    const max = Math.max(...values, 1);
    const padding = 24;
    const width = canvas.width;
    const height = canvas.height;
    const barWidth = kind === 'bar-h' ? (height - padding * 2) / values.length : (width - padding * 2) / values.length;
    ctx.font = '12px Inter, system-ui';
    ctx.fillStyle = '#1e293b';
    values.forEach((value, index) => {
      const color = PALETTE[index % PALETTE.length];
      ctx.fillStyle = color;
      if (kind === 'bar-h') {
        const barHeight = barWidth * 0.65;
        const x = padding;
        const y = padding + index * barWidth;
        const w = (width - padding * 2) * (value / max);
        ctx.fillRect(x, y, w, barHeight);
        ctx.fillStyle = '#1e293b';
        ctx.fillText(labels[index], x, y + barHeight + 12);
      } else {
        const w = Math.max(24, barWidth * 0.65);
        const x = padding + index * barWidth + (barWidth - w) / 2;
        const h = (height - padding * 2) * (value / max);
        const y = height - padding - h;
        ctx.fillRect(x, y, w, h);
        ctx.fillStyle = '#1e293b';
        ctx.fillText(labels[index], x, height - padding / 2);
      }
    });
  }
  document.querySelectorAll('canvas.chart').forEach(canvas => {
    const dpr = window.devicePixelRatio || 1;
    const rect = canvas.getBoundingClientRect();
    canvas.width = rect.width * dpr;
    canvas.height = rect.height * dpr;
    canvas.getContext('2d')?.scale(dpr, dpr);
    drawChart(canvas);
  });
})();
</script>
