<?php
require_once 'config.php';
cek_login();

$role = $_SESSION['role'];
$can_manage_menu = in_array($role, ['Owner', 'Admin']);
$can_view_omzet  = in_array($role, ['Owner', 'Admin']);

$msg = $_GET['msg'] ?? '';

$menus_res = mysqli_query($conn, "SELECT * FROM menus ORDER BY id DESC");
$menus_list = [];
while ($row = mysqli_fetch_assoc($menus_res)) {
    $menus_list[] = $row;
}

if ($role === 'Kasir') {
    $uid = (int)$_SESSION['user_id'];
    $trx_res = mysqli_query($conn, "
        SELECT t.*, u.nama_lengkap AS nama_kasir
        FROM transaksi t
        JOIN users u ON t.kasir_id = u.id
        WHERE t.kasir_id = $uid
        ORDER BY t.id DESC
    ");
} else {
    $trx_res = mysqli_query($conn, "
        SELECT t.*, u.nama_lengkap AS nama_kasir
        FROM transaksi t
        JOIN users u ON t.kasir_id = u.id
        ORDER BY t.id DESC
    ");
}

$omzet_total = 0;
if ($can_view_omzet) {
    $q_omzet = mysqli_query($conn, "SELECT COALESCE(SUM(total_bayar), 0) AS omzet FROM transaksi");
    $omzet_total = (int)mysqli_fetch_assoc($q_omzet)['omzet'];
}

$defaultMenuSvg = "data:image/svg+xml;base64," . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 200" width="320" height="200">
  <defs>
    <linearGradient id="mbg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#3a1e12"/>
      <stop offset="100%" stop-color="#7c421b"/>
    </linearGradient>
  </defs>
  <rect width="320" height="200" rx="14" fill="url(#mbg)"/>
  <ellipse cx="160" cy="112" rx="54" ry="42" fill="#fff6ea"/>
  <ellipse cx="160" cy="106" rx="44" ry="30" fill="#6f3b18"/>
  <path d="M214 102 H228 C238 102 242 110 242 119 C242 129 235 135 224 135 H214" fill="none" stroke="#fff6ea" stroke-width="8" stroke-linecap="round"/>
  <path d="M142 64 Q134 50 144 38" fill="none" stroke="#ffe5c2" stroke-width="4" stroke-linecap="round" opacity="0.6"/>
  <path d="M164 60 Q156 45 166 33" fill="none" stroke="#ffe5c2" stroke-width="4" stroke-linecap="round" opacity="0.65"/>
  <text x="160" y="182" text-anchor="middle" fill="#ffe4be" font-family="Segoe UI, Arial, sans-serif" font-size="13" font-weight="700" letter-spacing="1">KEDAI KOPI SENJA</text>
</svg>');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kasir &amp; Menu - Kedai Kopi Senja</title>
  <style>
    :root {
      --bg: #f6efe6;
      --card: #ffffff;
      --espresso: #2b1810;
      --caramel: #9c5726;
      --caramel-dark: #753e17;
      --ink: #231712;
      --muted: #6e5c52;
      --line: #e6d8c7;
      --accent-soft: #fdf3e7;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: "Segoe UI", Arial, sans-serif;
      background:
        radial-gradient(circle at 10% 8%, rgba(156, 87, 38, 0.12), transparent 35%),
        radial-gradient(circle at 90% 25%, rgba(43, 24, 16, 0.08), transparent 40%),
        var(--bg);
      color: var(--ink);
      line-height: 1.5;
    }

    .wrap {
      max-width: 1140px;
      margin: 0 auto;
      padding: 20px 18px 48px;
    }

    .topbar {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      background: linear-gradient(135deg, #2b1810, #4d2918);
      color: #fff6ea;
      padding: 16px 22px;
      border-radius: 16px;
      box-shadow: 0 12px 28px rgba(43, 24, 16, 0.16);
    }

    .brand-title {
      font-size: 20px;
      font-weight: 800;
      margin: 0;
    }

    .brand-sub {
      font-size: 12.5px;
      color: #ffd8a8;
      margin-top: 2px;
    }

    .user-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
      font-size: 13px;
    }

    .role-pill {
      background: rgba(255, 216, 168, 0.18);
      border: 1px solid rgba(255, 216, 168, 0.35);
      color: #ffe8c8;
      padding: 5px 11px;
      border-radius: 999px;
      font-weight: 700;
    }

    .btn-link, .btn-logout {
      text-decoration: none;
      padding: 7px 13px;
      border-radius: 9px;
      font-weight: 700;
      font-size: 13px;
    }

    .btn-link {
      background: rgba(255, 255, 255, 0.12);
      color: #fff;
    }

    .btn-logout {
      background: #ffb76b;
      color: #2b1810;
    }

    .stats-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 14px;
      margin-top: 18px;
    }

    .stat-card {
      background: var(--card);
      border: 1px solid var(--line);
      border-radius: 14px;
      padding: 16px 18px;
      box-shadow: 0 6px 18px rgba(43, 24, 16, 0.05);
    }

    .stat-label {
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: var(--muted);
      font-weight: 700;
    }

    .stat-value {
      font-size: 22px;
      font-weight: 800;
      color: var(--espresso);
      margin-top: 4px;
    }

    .card {
      background: var(--card);
      border: 1px solid var(--line);
      border-radius: 16px;
      padding: 20px 22px;
      margin-top: 20px;
      box-shadow: 0 10px 24px rgba(43, 24, 16, 0.06);
    }

    .card h2 {
      margin: 0 0 14px;
      font-size: 19px;
      color: var(--espresso);
    }

    .alert-ok {
      background: #ecfdf3;
      color: #067647;
      border: 1px solid #abefc6;
      padding: 11px 15px;
      border-radius: 10px;
      margin-top: 16px;
      font-size: 13.5px;
      font-weight: 600;
    }

    .menu-gallery {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(215px, 1fr));
      gap: 14px;
      margin-top: 14px;
    }

    .menu-item-card {
      border: 1px solid var(--line);
      border-radius: 14px;
      overflow: hidden;
      background: #fffcf8;
      display: flex;
      flex-direction: column;
    }

    .menu-item-card img {
      width: 100%;
      height: 135px;
      object-fit: cover;
      display: block;
      background: #3a1e12;
    }

    .menu-item-body {
      padding: 12px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }

    .cat-tag {
      display: inline-block;
      font-size: 11px;
      font-weight: 700;
      background: var(--accent-soft);
      color: var(--caramel-dark);
      padding: 2px 8px;
      border-radius: 999px;
      width: fit-content;
    }

    .menu-name {
      font-weight: 700;
      font-size: 15px;
      margin: 6px 0 2px;
      color: var(--espresso);
    }

    .menu-meta {
      font-size: 13px;
      color: var(--muted);
      margin-bottom: 10px;
    }

    .menu-price {
      font-weight: 800;
      color: var(--caramel-dark);
    }

    .del-link {
      margin-top: auto;
      font-size: 12.5px;
      color: #b42318;
      font-weight: 700;
      text-decoration: none;
    }

    .form-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      align-items: center;
      margin-bottom: 14px;
    }

    input[type="text"],
    input[type="number"],
    select {
      padding: 10px 12px;
      border-radius: 10px;
      border: 1px solid #d8c7b3;
      font-size: 14px;
      background: #fcfaf7;
    }

    input[type="file"] {
      font-size: 13px;
      max-width: 230px;
    }

    .btn-primary, .btn-secondary {
      border: none;
      border-radius: 10px;
      padding: 10px 15px;
      font-size: 13.5px;
      font-weight: 700;
      cursor: pointer;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--caramel), var(--espresso));
      color: #fff;
    }

    .btn-secondary {
      background: #f1e5d6;
      color: var(--espresso);
    }

    .btn-remove {
      background: #fee4e2;
      color: #b42318;
      border: none;
      border-radius: 8px;
      padding: 8px 11px;
      font-weight: 700;
      cursor: pointer;
    }

    .row-item {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      align-items: center;
      margin-bottom: 10px;
      padding: 10px;
      background: #fcf9f5;
      border: 1px solid #ede0d1;
      border-radius: 12px;
    }

    .row-subtotal {
      font-weight: 700;
      color: var(--espresso);
      min-width: 130px;
    }

    .total-bar {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      margin-top: 14px;
      padding-top: 14px;
      border-top: 1px dashed #d8c7b3;
    }

    .grand-total-text {
      font-size: 18px;
      font-weight: 800;
      color: var(--espresso);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 8px;
    }

    th, td {
      border-bottom: 1px solid #ece1d3;
      padding: 10px 8px;
      text-align: left;
      font-size: 13.5px;
    }

    th {
      color: var(--muted);
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .detail-link {
      color: var(--caramel-dark);
      font-weight: 700;
      text-decoration: none;
    }

    .detail-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <div>
        <h1 class="brand-title">Kedai Kopi Senja</h1>
        <div class="brand-sub">Sistem Kasir &amp; Manajemen Menu • Pertemuan 14</div>
      </div>
      <div class="user-actions">
        <span>Halo, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong></span>
        <span class="role-pill"><?= htmlspecialchars($role) ?></span>
        <a class="btn-link" href="../index.html">Portal</a>
        <a class="btn-logout" href="logout.php">Logout</a>
      </div>
    </div>

    <?php if ($msg === 'menu_saved'): ?>
      <div class="alert-ok">Data menu berhasil disimpan.</div>
    <?php elseif ($msg === 'menu_deleted'): ?>
      <div class="alert-ok">Menu berhasil dihapus.</div>
    <?php endif; ?>

    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-label">Total Menu Aktif</div>
        <div class="stat-value"><?= count($menus_list) ?> Item</div>
      </div>
      <?php if ($can_view_omzet): ?>
      <div class="stat-card">
        <div class="stat-label">Total Omzet (<?= htmlspecialchars($role) ?>)</div>
        <div class="stat-value"><?= format_rupiah($omzet_total) ?></div>
      </div>
      <?php endif; ?>
    </div>

    <?php if ($can_manage_menu): ?>
    <div class="card">
      <h2>Manajemen Menu (Tambah &amp; Upload Gambar)</h2>
      <form action="menu_save.php" method="POST" enctype="multipart/form-data" class="form-grid">
        <input type="text" name="nama_menu" placeholder="Nama Menu (cth: Kopi Gula Aren)" required>
        <select name="kategori" required>
          <option value="Kopi">Kopi</option>
          <option value="Non-Kopi">Non-Kopi</option>
          <option value="Makanan">Makanan</option>
        </select>
        <input type="number" name="harga" placeholder="Harga (Rp)" min="100" required>
        <input type="number" name="stok" placeholder="Stok" min="0" required>
        <input type="file" name="gambar" accept="image/*">
        <button type="submit" class="btn-primary">Simpan Menu</button>
      </form>

      <div class="menu-gallery">
        <?php foreach ($menus_list as $m): ?>
          <?php
            $imgSrc = (!empty($m['gambar']) && file_exists("uploads/" . $m['gambar']))
              ? "uploads/" . htmlspecialchars($m['gambar'])
              : $defaultMenuSvg;
          ?>
          <div class="menu-item-card">
            <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($m['nama_menu']) ?>">
            <div class="menu-item-body">
              <span class="cat-tag"><?= htmlspecialchars($m['kategori']) ?></span>
              <div class="menu-name"><?= htmlspecialchars($m['nama_menu']) ?></div>
              <div class="menu-meta">
                <span class="menu-price"><?= format_rupiah($m['harga']) ?></span> &bull; Stok: <strong><?= (int)$m['stok'] ?></strong>
              </div>
              <a class="del-link" href="menu_delete.php?id=<?= (int)$m['id'] ?>" onclick="return confirm('Hapus menu ini?')">Hapus Menu</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <div class="card">
      <h2>Form Transaksi Kasir (Multi-Item)</h2>
      <form action="transaksi_proses.php" method="POST">
        <div class="form-grid">
          <label for="nama_pelanggan"><strong>Nama Pelanggan:</strong></label>
          <input type="text" id="nama_pelanggan" name="nama_pelanggan" placeholder="Masukkan nama pelanggan" required>
          <button type="button" class="btn-secondary" onclick="tambahBaris()">+ Tambah Item</button>
        </div>

        <div id="item-container">
          <div class="row-item">
            <select name="menu_id[]" class="menu-select" onchange="hitungTotal()" required>
              <option value="" data-harga="0">-- Pilih Menu --</option>
              <?php foreach ($menus_list as $m): ?>
                <option value="<?= (int)$m['id'] ?>" data-harga="<?= (int)$m['harga'] ?>">
                  <?= htmlspecialchars($m['nama_menu']) ?> (<?= format_rupiah($m['harga']) ?> | Stok: <?= (int)$m['stok'] ?>)
                </option>
              <?php endforeach; ?>
            </select>
            <input type="number" name="jumlah[]" class="qty-input" value="1" min="1" oninput="hitungTotal()" required>
            <span class="row-subtotal">Subtotal: Rp 0</span>
          </div>
        </div>

        <div class="total-bar">
          <div class="grand-total-text">Total Bayar: <span id="grand-total">Rp 0</span></div>
          <button type="submit" class="btn-primary">Simpan &amp; Proses Transaksi</button>
        </div>
      </form>
    </div>

    <div class="card">
      <h2>Riwayat Transaksi</h2>
      <table>
        <thead>
          <tr>
            <th>Kode Transaksi</th>
            <th>Nama Pelanggan</th>
            <th>Kasir</th>
            <th>Total Bayar</th>
            <th>Tanggal</th>
            <th>Nota</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($t = mysqli_fetch_assoc($trx_res)): ?>
          <tr>
            <td><strong><?= htmlspecialchars($t['kode_transaksi']) ?></strong></td>
            <td><?= htmlspecialchars($t['nama_pelanggan']) ?></td>
            <td><?= htmlspecialchars($t['nama_kasir']) ?></td>
            <td><?= format_rupiah($t['total_bayar']) ?></td>
            <td><?= htmlspecialchars($t['tanggal_transaksi']) ?></td>
            <td><a class="detail-link" href="detail_transaksi.php?id=<?= (int)$t['id'] ?>">Lihat Detail</a></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    const menuOptionsHtml = `
      <option value="" data-harga="0">-- Pilih Menu --</option>
      <?php foreach ($menus_list as $m): ?>
        <option value="<?= (int)$m['id'] ?>" data-harga="<?= (int)$m['harga'] ?>">
          <?= htmlspecialchars($m['nama_menu'], ENT_QUOTES) ?> (<?= format_rupiah($m['harga']) ?> | Stok: <?= (int)$m['stok'] ?>)
        </option>
      <?php endforeach; ?>
    `;

    function tambahBaris() {
      const container = document.getElementById('item-container');
      const div = document.createElement('div');
      div.className = 'row-item';
      div.innerHTML = `
        <select name="menu_id[]" class="menu-select" onchange="hitungTotal()" required>${menuOptionsHtml}</select>
        <input type="number" name="jumlah[]" class="qty-input" value="1" min="1" oninput="hitungTotal()" required>
        <span class="row-subtotal">Subtotal: Rp 0</span>
        <button type="button" class="btn-remove" onclick="this.parentElement.remove(); hitungTotal();">Hapus</button>
      `;
      container.appendChild(div);
    }

    function formatRp(num) {
      return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function hitungTotal() {
      let grand = 0;
      document.querySelectorAll('.row-item').forEach(row => {
        const sel = row.querySelector('.menu-select');
        const qty = parseInt(row.querySelector('.qty-input').value || 0, 10);
        const harga = parseInt(sel.selectedOptions[0]?.dataset.harga || 0, 10);
        const sub = harga * qty;
        row.querySelector('.row-subtotal').textContent = 'Subtotal: ' + formatRp(sub);
        grand += sub;
      });
      document.getElementById('grand-total').textContent = formatRp(grand);
    }
  </script>
</body>
</html>