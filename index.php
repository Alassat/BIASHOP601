<?php
$dataDir = __DIR__ . '/data';
$dataReady = file_exists("$dataDir/users.json") && file_exists("$dataDir/products.json");
$users = $dataReady ? json_decode(file_get_contents("$dataDir/users.json"), true) : [];
$userIds = array_column($users, 'user_id');
sort($userIds);
$userIds = array_slice($userIds, 0, 50);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SmartShop — توصيات مخصصة لك</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
  * { font-family: 'Cairo', sans-serif; }

  body { background: #f5f4f0; color: #2d2d2d; min-height: 100vh; }

  /* ─── Header ─── */
  .hero {
    background: #ffffff;
    border-bottom: 1px solid #e8e5df;
    padding: 1.4rem 0;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
  }
  .logo-icon {
    width: 48px; height: 48px;
    background: #2d8a4e;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; color: white;
  }
  .hero-title { font-size: 1.4rem; font-weight: 800; margin: 0; color: #1a1a1a; }
  .hero-sub { font-size: 0.78rem; color: #888; margin: 0; }

  .users-badge {
    background: #f0faf4;
    border: 1px solid #c3e6cb;
    border-radius: 20px; padding: 0.3rem 0.9rem;
    font-size: 0.78rem; color: #2d8a4e;
    display: inline-flex; align-items: center; gap: 6px;
  }

  /* ─── Control Panel ─── */
  .control-panel {
    background: #ffffff;
    border: 1px solid #e8e5df;
    border-radius: 16px; padding: 1.4rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
  }
  .form-label { color: #555; font-weight: 600; font-size: 0.85rem; }
  .form-select, .form-control {
    background: #fafaf8 !important;
    border: 1px solid #ddd !important;
    color: #2d2d2d !important;
    border-radius: 10px !important;
  }
  .form-select:focus, .form-control:focus {
    border-color: #2d8a4e !important;
    box-shadow: 0 0 0 3px rgba(45,138,78,0.12) !important;
  }
  .btn-recommend {
    background: #2d8a4e;
    border: none; border-radius: 10px;
    color: white; font-weight: 700; font-size: 0.9rem;
    padding: 0.6rem 1.8rem;
    transition: all 0.25s;
  }
  .btn-recommend:hover { background: #236b3d; transform: translateY(-1px); color: white;
    box-shadow: 0 4px 14px rgba(45,138,78,0.3); }
  .btn-recommend:disabled { opacity: 0.55; transform: none; box-shadow: none; }

  /* ─── How it works ─── */
  .how-section {
    background: #ffffff;
    border: 1px solid #e8e5df;
    border-radius: 16px;
    padding: 1.25rem 1.35rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
  }
  .how-section h2 {
    font-size: 1rem;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0 0 1rem 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  .how-section h2 i { color: #2d8a4e; font-size: 1.1rem; }
  .how-steps {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
  }
  .how-step {
    background: #fafaf8;
    border: 1px solid #eee;
    border-radius: 12px;
    padding: 1rem;
    text-align: center;
  }
  .how-step-num {
    width: 32px; height: 32px;
    margin: 0 auto 0.5rem;
    background: #2d8a4e;
    color: #fff;
    border-radius: 50%;
    font-size: 0.85rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .how-step-title {
    font-weight: 700;
    font-size: 0.88rem;
    color: #333;
    margin-bottom: 0.35rem;
  }
  .how-step p {
    margin: 0;
    font-size: 0.78rem;
    color: #888;
    line-height: 1.55;
  }

  /* ─── User Info Card ─── */
  .user-card {
    background: #ffffff;
    border: 1px solid #e8e5df;
    border-radius: 14px; padding: 1.1rem;
    margin-bottom: 1.5rem; display: none;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
  }
  .user-avatar {
    width: 48px; height: 48px;
    background: #edf7f1;
    border: 2px solid #c3e6cb;
    border-radius: 50%; display: flex; align-items: center;
    justify-content: center; font-size: 1.2rem; color: #2d8a4e;
    flex-shrink: 0;
  }
  .user-name { font-weight: 700; font-size: 1rem; color: #1a1a1a; }
  .user-meta span { font-size: 0.8rem; color: #888; margin-left: 1rem; }

  /* ─── Stats Bar ─── */
  .stats-bar {
    display: none;
    background: #ffffff;
    border: 1px solid #e8e5df;
    border-radius: 12px; padding: 0.9rem 1.2rem;
    margin-bottom: 1.5rem;
    gap: 1.5rem; flex-wrap: wrap;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
  }
  .stat-item { text-align: center; }
  .stat-val { font-size: 1.3rem; font-weight: 800; color: #2d8a4e; line-height: 1; }
  .stat-label { font-size: 0.72rem; color: #aaa; margin-top: 2px; }

  /* ─── Product Cards ─── */
  .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1rem; }

  .product-card {
    background: #ffffff;
    border: 1px solid #e8e5df;
    border-radius: 16px; padding: 1.2rem;
    transition: all 0.25s; cursor: default;
    position: relative; overflow: hidden;
    animation: fadeInUp 0.4s ease both;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
  }
  .product-card:hover {
    transform: translateY(-3px);
    border-color: #a8d5b5;
    box-shadow: 0 8px 24px rgba(45,138,78,0.1);
  }
  .product-card::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 3px;
    background: #2d8a4e;
    opacity: 0; transition: opacity 0.25s;
  }
  .product-card:hover::before { opacity: 1; }

  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .cat-badge {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 0.72rem; padding: 0.25rem 0.65rem;
    border-radius: 20px; font-weight: 600; margin-bottom: 0.8rem;
  }
  .cat-Electronics  { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
  .cat-Clothes      { background: #fdf2f8; color: #be185d; border: 1px solid #fbcfe8; }
  .cat-Toys         { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
  .cat-Perfumes     { background: #f5f3ff; color: #7c3aed; border: 1px solid #ddd6fe; }
  .cat-Books        { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
  .cat-Home         { background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }

  .product-id { font-size: 0.72rem; color: #bbb; margin-bottom: 0.3rem; }
  .product-price { font-size: 1.4rem; font-weight: 800; color: #1a1a1a; }
  .product-currency { font-size: 0.8rem; color: #aaa; }

  .match-bar-wrap { margin-top: 0.8rem; }
  .match-label { font-size: 0.72rem; color: #aaa; display: flex; justify-content: space-between; margin-bottom: 4px; }
  .match-bar { height: 6px; background: #f0ece6; border-radius: 10px; overflow: hidden; }
  .match-fill { height: 100%; background: #2d8a4e; border-radius: 10px; transition: width 0.8s ease; }

  .rank-badge {
    position: absolute; top: 0.8rem; left: 0.8rem;
    width: 26px; height: 26px; border-radius: 50%;
    background: #e8e5df; color: #666;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.72rem; font-weight: 800;
  }
  .rank-1 { background: #fef3c7; color: #d97706; border: 1px solid #fde68a; }
  .rank-2 { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }
  .rank-3 { background: #fef2f2; color: #b45309; border: 1px solid #fecaca; }

  /* ─── Loading ─── */
  .loading-wrap { display: none; text-align: center; padding: 4rem 0; }
  .dna-loader {
    width: 50px; height: 50px; margin: 0 auto 1rem;
    border: 3px solid #e8e5df;
    border-top-color: #2d8a4e;
    border-radius: 50%; animation: spin 0.8s linear infinite;
  }
  @keyframes spin { to { transform: rotate(360deg); } }
  .loading-text { color: #2d8a4e; font-weight: 600; }
  .loading-sub  { color: #aaa; font-size: 0.82rem; }

  /* ─── Empty State ─── */
  .empty-state { text-align: center; padding: 4rem 0; color: #bbb; display: none; }
  .empty-state i { font-size: 3rem; color: #ddd; margin-bottom: 1rem; }

  /* ─── Welcome ─── */
  .welcome-state { text-align: center; padding: 3rem 0; }
  .welcome-icon {
    width: 80px; height: 80px; border-radius: 50%;
    background: #edf7f1; margin: 0 auto 1rem;
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem; color: #2d8a4e;
    border: 2px solid #c3e6cb;
  }

  /* ─── No Data Warning ─── */
  .no-data-warn {
    background: #fef2f2; border: 1px solid #fecaca;
    border-radius: 12px; padding: 1rem; color: #b91c1c;
    margin-bottom: 1rem;
  }

  /* ─── Footer ─── */
  footer {
    border-top: 1px solid #e8e5df;
    padding: 1.5rem 0 1.25rem;
    margin-top: 3rem;
    background: #fff;
    color: #888;
    font-size: 0.78rem;
  }
  .footer-line { text-align: center; margin-bottom: 1rem; color: #bbb; }
  .team-credits {
    max-width: 640px;
    margin: 0 auto 1rem;
    padding: 0 1rem;
  }
  .team-credits h3 {
    font-size: 0.85rem;
    font-weight: 700;
    color: #2d8a4e;
    text-align: center;
    margin: 0 0 0.75rem 0;
  }
  .team-table-wrap {
    overflow-x: auto;
    border: 1px solid #e8e5df;
    border-radius: 12px;
    background: #fafaf8;
  }
  table.team-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.78rem;
    color: #444;
    margin: 0;
  }
  table.team-table th {
    background: #edf7f1;
    color: #2d8a4e;
    font-weight: 700;
    padding: 0.55rem 0.85rem;
    border-bottom: 1px solid #e8e5df;
    text-align: center;
    width: 50%;
  }
  table.team-table td {
    padding: 0.65rem 0.85rem;
    border-bottom: 1px solid #eee;
    vertical-align: top;
    text-align: center;
  }
  table.team-table tr:last-child td { border-bottom: none; }
  table.team-table .tm-name { font-weight: 600; color: #333; display: block; margin-bottom: 0.2rem; }
  table.team-table .tm-id {
    font-size: 0.72rem;
    color: #666;
    font-family: ui-monospace, monospace;
    background: #fff;
    padding: 0.15rem 0.4rem;
    border-radius: 4px;
    display: inline-block;
  }
  table.team-table td.empty-cell { background: #fafaf8; }
</style>
</head>
<body>

<!-- ══════════════════ HEADER ══════════════════ -->
<header class="hero">
  <div class="container hero-content">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
      <div class="d-flex align-items-center gap-3">
        <div class="logo-icon"><i class="fa-solid fa-bag-shopping"></i></div>
        <div>
          <h1 class="hero-title">SmartShop <span style="font-weight:400; font-size:1rem; color:#888;">— متجر التوصيات الذكية</span></h1>
          <p class="hero-sub">توصيات مخصصة بناءً على اهتماماتك</p>
        </div>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <span class="users-badge"><i class="fa-solid fa-users"></i> <?= count($userIds) ?> مستخدم</span>
      </div>
    </div>
  </div>
</header>

<!-- ══════════════════ MAIN ══════════════════ -->
<main class="container py-4">

  <?php if (!$dataReady): ?>
  <div class="no-data-warn">
    <i class="fa-solid fa-triangle-exclamation me-2"></i>
    <strong>ملفات البيانات غير موجودة.</strong>
    شغّل أولاً: <code>python convert_data.py</code> من داخل مجلد <code>website/</code>
  </div>
  <?php endif; ?>

  <!-- Control Panel -->
  <div class="control-panel">
    <div class="row g-3 align-items-end">
      <div class="col-sm-5">
        <label class="form-label"><i class="fa-solid fa-user me-1"></i> اختر المستخدم</label>
        <select id="userSelect" class="form-select" <?= !$dataReady ? 'disabled' : '' ?>>
          <option value="">-- اختر مستخدماً --</option>
          <?php foreach ($userIds as $uid): ?>
          <option value="<?= $uid ?>">مستخدم #<?= $uid ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-sm-3">
        <label class="form-label"><i class="fa-solid fa-list-ol me-1"></i> عدد التوصيات</label>
        <select id="nSelect" class="form-select">
          <option value="5" selected>5 توصيات</option>
          <option value="7">7 توصيات</option>
          <option value="10">10 توصيات</option>
        </select>
      </div>
      <div class="col-sm-4">
        <button id="btnRecommend" class="btn btn-recommend w-100" <?= !$dataReady ? 'disabled' : '' ?>>
          <i class="fa-solid fa-magnifying-glass me-2"></i>اعرض التوصيات
        </button>
      </div>
    </div>
  </div>

  <!-- كيف تعمل؟ -->
  <section class="how-section" aria-labelledby="how-heading">
    <h2 id="how-heading"><i class="fa-regular fa-circle-question"></i> كيف تعمل؟</h2>
    <div class="how-steps">
      <div class="how-step">
        <div class="how-step-num">1</div>
        <div class="how-step-title">اختر مستخدماً</div>
        <p>من القائمة أعلاه، حتى نعرف لمن نجهّز الاقتراحات.</p>
      </div>
      <div class="how-step">
        <div class="how-step-num">2</div>
        <div class="how-step-title">نراجع نشاطه مع المنتجات</div>
        <p>ما شاهده، ما أعجبه، والأسعار التي تكرّرت عنده — بشكل مجمّع وبدون تفاصيل شخصية حساسة.</p>
      </div>
      <div class="how-step">
        <div class="how-step-num">3</div>
        <div class="how-step-title">تظهر لك المنتجات المقترحة</div>
        <p>قائمة جديدة لم يعرضها من قبل، قريبة من ذوقه ونطاق سعره المعتاد.</p>
      </div>
    </div>
  </section>

  <!-- User Info -->
  <div class="user-card" id="userCard">
    <div class="d-flex align-items-center gap-3">
      <div class="user-avatar"><i class="fa-solid fa-user"></i></div>
      <div>
        <div class="user-name" id="userName">—</div>
        <div class="user-meta">
          <span><i class="fa-solid fa-cake-candles me-1"></i><span id="userAge">—</span> سنة</span>
          <span><i class="fa-solid fa-location-dot me-1"></i><span id="userCountry">—</span></span>
        </div>
      </div>
    </div>
  </div>

  <!-- Stats Bar -->
  <div class="stats-bar d-flex" id="statsBar">
    <div class="stat-item">
      <div class="stat-val" id="statCount">—</div>
      <div class="stat-label">منتج مقترح</div>
    </div>
    <div class="stat-item">
      <div class="stat-val" id="statGens">35</div>
      <div class="stat-label">جولة تحليل</div>
    </div>
    <div class="stat-item">
      <div class="stat-val" id="statPop">25</div>
      <div class="stat-label">خيار تمت مقارنته</div>
    </div>
    <div class="stat-item">
      <div class="stat-val" id="statTime">—</div>
      <div class="stat-label">وقت التنفيذ (ms)</div>
    </div>
  </div>

  <!-- Loading -->
  <div class="loading-wrap" id="loadingWrap">
    <div class="dna-loader"></div>
    <div class="loading-text">جاري تحليل تفضيلاتك...</div>
    <div class="loading-sub">نختار لك المنتجات الأنسب</div>
  </div>

  <!-- Welcome -->
  <div class="welcome-state" id="welcomeState">
    <div class="welcome-icon"><i class="fa-solid fa-star"></i></div>
    <h5 style="color:#2d8a4e; font-weight:700;">اختر مستخدماً لتبدأ</h5>
    <p style="color:#aaa; font-size:0.85rem;">
      سنحلل اهتماماته وعاداته الشرائية<br>
      ونقترح له المنتجات الأنسب تلقائياً
    </p>
  </div>

  <!-- Empty -->
  <div class="empty-state" id="emptyState">
    <i class="fa-solid fa-box-open"></i>
    <p>لم يتم إيجاد توصيات لهذا المستخدم</p>
  </div>

  <!-- Products Grid -->
  <div class="products-grid" id="productsGrid"></div>

</main>

<footer>
  <div class="footer-line">SmartShop &nbsp;|&nbsp; توصيات ذكية مخصصة &nbsp;|&nbsp; 2026</div>
  <div class="team-credits">
    <h3><i class="fa-solid fa-people-group me-1"></i> فريق العمل — BIA601</h3>
    <div class="team-table-wrap">
      <table class="team-table">
        <thead>
          <tr>
            <th scope="col">C3</th>
            <th scope="col">C5</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><span class="tm-name">نهلة بيان</span><span class="tm-id">nahla_204476</span></td>
            <td><span class="tm-name">يزن شمس الدين</span><span class="tm-id">yazan_153284</span></td>
          </tr>
          <tr>
            <td><span class="tm-name">إسراء الجوال</span><span class="tm-id">esraa_205399</span></td>
            <td><span class="tm-name">نغم حماد</span><span class="tm-id">nagham_201757</span></td>
          </tr>
          <tr>
            <td><span class="tm-name">بديعة عبد الرحمن</span><span class="tm-id">badiaa_209410</span></td>
            <td><span class="tm-name">آلاء السلامة</span><span class="tm-id">alaa_168824</span></td>
          </tr>
          <tr>
            <td class="empty-cell"></td>
            <td><span class="tm-name">اسراء شافعه</span><span class="tm-id">esraa_203000</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</footer>

<script>
const catIcons = {
  'Electronics':      'fa-laptop',
  'Clothes':          'fa-shirt',
  'Toys':             'fa-gamepad',
  'Perfumes':         'fa-spray-can-sparkles',
  'Books':            'fa-book',
  'Home Appliances':  'fa-blender',
};
const catClass = {
  'Electronics':      'cat-Electronics',
  'Clothes':          'cat-Clothes',
  'Toys':             'cat-Toys',
  'Perfumes':         'cat-Perfumes',
  'Books':            'cat-Books',
  'Home Appliances':  'cat-Home',
};

function matchLabel(score, max) {
  const pct = Math.round((score / max) * 100);
  if (pct >= 80) return 'تطابق ممتاز';
  if (pct >= 50) return 'تطابق جيد';
  return 'تطابق مقبول';
}

function renderProducts(products) {
  const grid = document.getElementById('productsGrid');
  grid.innerHTML = '';
  products.forEach((p, idx) => {
    const cat      = p.category || 'Other';
    const icon     = catIcons[cat]  || 'fa-tag';
    const cls      = catClass[cat]  || 'cat-Electronics';
    const score    = p.match_score  || 0;
    const maxScore = p.max_score    || 8;
    const pct      = Math.round((score / maxScore) * 100);
    const rank     = idx + 1;
    const rankCls  = rank <= 3 ? `rank-${rank}` : '';
    const delay    = idx * 60;

    grid.innerHTML += `
      <div class="product-card" style="animation-delay:${delay}ms">
        <div class="rank-badge ${rankCls}">${rank}</div>
        <div class="cat-badge ${cls}">
          <i class="fa-solid ${icon}"></i> ${cat}
        </div>
        <div class="product-id"># المنتج ${p.product_id}</div>
        <div class="product-price">
          ${Number(p.price).toLocaleString('ar-SA')}
          <span class="product-currency">ر.س</span>
        </div>
        <div class="match-bar-wrap">
          <div class="match-label">
            <span>${matchLabel(score, maxScore)}</span>
            <span>${pct}%</span>
          </div>
          <div class="match-bar">
            <div class="match-fill" style="width:0%" data-width="${pct}%"></div>
          </div>
        </div>
      </div>`;
  });

  // Animate bars after render
  setTimeout(() => {
    document.querySelectorAll('.match-fill').forEach(el => {
      el.style.width = el.dataset.width;
    });
  }, 100);
}

document.getElementById('btnRecommend').addEventListener('click', async () => {
  const userId = document.getElementById('userSelect').value;
  const n      = document.getElementById('nSelect').value;
  if (!userId) { alert('الرجاء اختيار مستخدم أولاً'); return; }

  // Show loading
  document.getElementById('welcomeState').style.display   = 'none';
  document.getElementById('emptyState').style.display     = 'none';
  document.getElementById('productsGrid').innerHTML       = '';
  document.getElementById('userCard').style.display       = 'none';
  document.getElementById('statsBar').style.display       = 'none';
  document.getElementById('loadingWrap').style.display    = 'block';
  document.getElementById('btnRecommend').disabled        = true;

  try {
    const res  = await fetch(`recommend.php?user_id=${userId}&n=${n}`);
    const data = await res.json();

    document.getElementById('loadingWrap').style.display = 'none';
    document.getElementById('btnRecommend').disabled     = false;

    if (data.error) { alert(data.error); return; }

    // User card
    const u = data.user;
    document.getElementById('userCard').style.display = 'flex';
    document.getElementById('userName').textContent    = `مستخدم #${u.user_id}`;
    document.getElementById('userAge').textContent     = u.age;
    document.getElementById('userCountry').textContent = u.country;

    // Stats
    document.getElementById('statsBar').style.display = 'flex';
    document.getElementById('statCount').textContent  = data.count;
    document.getElementById('statGens').textContent   = data.generations;
    document.getElementById('statPop').textContent    = data.population_size;
    document.getElementById('statTime').textContent   = data.time_ms;

    if (data.count === 0) {
      document.getElementById('emptyState').style.display = 'block';
    } else {
      renderProducts(data.recommendations);
    }
  } catch (e) {
    document.getElementById('loadingWrap').style.display = 'none';
    document.getElementById('btnRecommend').disabled     = false;
    document.getElementById('welcomeState').style.display = 'block';
    alert('خطأ في الاتصال: ' + e.message);
  }
});
</script>
</body>
</html>
