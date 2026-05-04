<header class="topbar"><button class="menu">☰</button><h1>Command Center</h1><div><span class="bell">♧<b>3</b></span><span>?</span><button>Ops Team⌄</button></div></header>
<section class="main-grid">
  <div class="workspace">
    <section class="metrics">
      <article><span>Active Incidents</span><strong class="danger">6</strong><small>Open incidents</small></article>
      <article><span>MTTR (7d)</span><strong>42m</strong><small>Mean time to resolution</small></article>
      <article><span>MTTR (30d)</span><strong>38m</strong><small>Mean time to resolution</small></article>
      <article><span>Impacted Services</span><strong class="orange">4</strong><small>Degraded or down</small></article>
      <article><span>Alerts (24h)</span><strong class="orange">23</strong><small>Triggered alerts</small></article>
    </section>
    <article class="panel incidents">
      <div class="panel-head"><h2>Active Incidents</h2><div><input placeholder="Search incidents..." /><button>Severity⌄</button><button>Status⌄</button><button>Filters</button></div></div>
      <table><thead><tr><th>ID</th><th>Title</th><th>Severity</th><th>Status</th><th>Service</th><th>Created</th><th>MTTR</th><th></th></tr></thead><tbody>
        <tr><td>INC-2025-1042</td><td>Checkout service is down</td><td><mark class="critical">Critical</mark></td><td><mark class="active">Active</mark></td><td>Checkout</td><td>10:21 AM</td><td>18m</td><td>⋮</td></tr>
        <tr><td>INC-2025-1041</td><td>Database replication lag high</td><td><mark class="high">High</mark></td><td><mark class="active">Active</mark></td><td>Database</td><td>10:17 AM</td><td>22m</td><td>⋮</td></tr>
        <tr><td>INC-2025-1038</td><td>Payment gateway errors</td><td><mark class="high">High</mark></td><td><mark class="active">Active</mark></td><td>Payments</td><td>09:45 AM</td><td>54m</td><td>⋮</td></tr>
        <tr><td>INC-2025-1037</td><td>Mobile API error rate high</td><td><mark class="medium">Medium</mark></td><td><mark class="active">Active</mark></td><td>Mobile API</td><td>09:30 AM</td><td>1h 09m</td><td>⋮</td></tr>
        <tr><td>INC-2025-1035</td><td>File upload failures</td><td><mark class="medium">Medium</mark></td><td><mark class="active">Active</mark></td><td>Storage</td><td>09:12 AM</td><td>1h 27m</td><td>⋮</td></tr>
        <tr><td>INC-2025-1033</td><td>Email delivery delayed</td><td><mark class="low">Low</mark></td><td><mark class="active">Active</mark></td><td>Email</td><td>08:45 AM</td><td>1h 54m</td><td>⋮</td></tr>
      </tbody></table><footer>Showing 1 to 6 of 6 incidents <span><button>‹</button><button class="page">1</button><button>›</button></span></footer>
    </article>
    <article class="panel impact"><h2>Service Impact</h2><div class="impact-grid"><div><strong>🛒 Checkout</strong><em class="down">Down</em><b>100%</b><i class="spark red"></i></div><div><strong>▤ Database</strong><em>Degraded</em><b>55%</b><i class="spark orange"></i></div><div><strong>▯ Mobile API</strong><em>Degraded</em><b>32%</b><i class="spark yellow"></i></div><div><strong>▱ Payments</strong><em>Degraded</em><b>45%</b><i class="spark orange"></i></div><div><strong>✉ Email</strong><em class="ok">Operational</em><b>0%</b><i class="spark green"></i></div></div></article>
  </div>
  <aside class="timeline-panel">
    <h2>Timeline</h2><div class="filters"><button>All Events⌄</button><button>☷</button></div>
    <div class="event critical"><i>!</i><strong>INC-2025-1042 <span>created</span></strong><time>10:21 AM</time><p>Checkout service is down</p><mark>Critical</mark></div>
    <div class="event high"><i>!</i><strong>INC-2025-1041 <span>acknowledged</span></strong><time>10:17 AM</time><p>Database replication lag high</p><mark>High</mark></div>
    <div class="event info"><i>↗</i><strong>INC-2025-1040 <span>resolved</span></strong><time>10:02 AM</time><p>Search service degraded</p><mark>Medium</mark><small>Resolution time: 32m</small></div>
    <div class="event info"><i>i</i><strong>INC-2025-1039 <span>updated</span></strong><time>09:58 AM</time><p>CDN latency elevated</p><mark>Medium</mark><small>Assignee: Network Team</small></div>
    <div class="event high"><i>!</i><strong>INC-2025-1038 <span>acknowledged</span></strong><time>09:45 AM</time><p>Payment gateway errors</p><mark>High</mark></div>
    <a>View full timeline →</a>
  </aside>
</section>
