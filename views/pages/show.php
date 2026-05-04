<header class="topbar">
  <button class="menu" type="button">☰</button>
  <div>
    <h1><?= htmlspecialchars($page['title']) ?></h1>
    <p><?= htmlspecialchars($page['summary']) ?></p>
  </div>
  <div>
    <span class="bell">!</span>
    <button type="button">Export</button>
    <button type="button">Ops Team</button>
  </div>
</header>

<section class="workspace module-page">
  <?php if (!empty($page['metrics'])): ?>
    <div class="metrics module-metrics">
      <?php foreach ($page['metrics'] as [$label, $value]): ?>
        <article>
          <span><?= htmlspecialchars($label) ?></span>
          <strong><?= htmlspecialchars($value) ?></strong>
          <small>Updated live</small>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <article class="panel module-panel">
    <div class="panel-head">
      <h2><?= htmlspecialchars($page['title']) ?> workspace</h2>
      <div>
        <input data-search placeholder="Search <?= strtolower(htmlspecialchars($page['title'])) ?>...">
        <select data-filter>
          <option value="all">All statuses</option>
          <option value="Active">Active</option>
          <option value="Ready">Ready</option>
          <option value="Draft">Draft</option>
          <option value="High">High</option>
          <option value="Connected">Connected</option>
        </select>
        <select data-owner>
          <option value="all">All owners</option>
          <option value="Ops">Ops</option>
          <option value="Platform">Platform</option>
          <option value="Data">Data</option>
          <option value="Admin">Admin</option>
        </select>
        <button type="button" data-new-row>New item</button>
      </div>
    </div>
    <div class="module-table">
      <table>
        <thead>
          <tr>
            <?php foreach ($page['columns'] as $column): ?>
              <th><?= htmlspecialchars($column) ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($page['rows'] as $row): ?>
            <tr>
              <?php foreach ($row as $index => $cell): ?>
                <td data-label="<?= htmlspecialchars($page['columns'][$index] ?? 'Value') ?>">
                  <?php if ($index === count($row) - 1): ?>
                    <mark class="<?= strtolower((string) $cell) === 'active' ? 'active' : 'medium' ?>"><?= htmlspecialchars($cell) ?></mark>
                  <?php else: ?>
                    <?= htmlspecialchars($cell) ?>
                  <?php endif; ?>
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </article>

  <section class="module-grid">
    <article class="panel">
      <h2>Operational notes</h2>
      <p>Este modulo esta conectado al layout principal y sirve como pantalla funcional de portafolio: permite navegar, filtrar visualmente y presentar datos reales de negocio.</p>
      <div class="module-actions"><button type="button" data-open-panel="task">Create task</button><button type="button" data-open-panel="owner">Assign owner</button><button type="button" data-open-panel="audit">View audit</button></div>
    </article>
    <article class="panel">
      <h2>Activity stream</h2>
      <div class="event info"><i>i</i><strong>Rule updated</strong><p>Automation policy refreshed by Ops Team.</p><small>10 minutes ago</small></div>
      <div class="event high"><i>!</i><strong>Review required</strong><p>One item needs owner confirmation.</p><small>34 minutes ago</small></div>
    </article>
  </section>
</section>
