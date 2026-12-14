<?php
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$lastRole = $_POST['selected_role'] ?? '';
$lastUsername = $_POST['username'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT id, username, password, nama_lengkap, role FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);

    $password_valid = false;
    if ($user) {
        if (password_verify($password, $user['password'])) {
            $password_valid = true;
        } elseif (hash_equals($user['password'], $password)) {
            $password_valid = true;
        }
    }

    if ($password_valid) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah. Silakan periksa kembali.";
    }
}

function makeImg($svg) {
    return "data:image/svg+xml;base64," . base64_encode($svg);
}

$imgOwner = makeImg('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 360 220" width="360" height="220">
  <defs>
    <linearGradient id="g1" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#3b1d12"/>
      <stop offset="100%" stop-color="#7c3f18"/>
    </linearGradient>
  </defs>
  <rect width="360" height="220" rx="16" fill="url(#g1)"/>
  <circle cx="180" cy="84" r="36" fill="#ffd8a8"/>
  <path d="M144 64 L156 36 L180 54 L204 36 L216 64 Z" fill="#f7b731" stroke="#ffeaa7" stroke-width="2"/>
  <circle cx="168" cy="84" r="3.5" fill="#2b1810"/>
  <circle cx="192" cy="84" r="3.5" fill="#2b1810"/>
  <path d="M169 97 Q180 105 191 97" fill="none" stroke="#2b1810" stroke-width="3" stroke-linecap="round"/>
  <path d="M118 188 C118 144 146 126 180 126 C214 126 242 144 242 188 Z" fill="#f6efe6"/>
  <text x="180" y="209" text-anchor="middle" fill="#ffd8a8" font-family="Segoe UI, Arial, sans-serif" font-size="14" font-weight="700" letter-spacing="1.5">OWNER • PIMPINAN</text>
</svg>');

$imgAdmin = makeImg('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 360 220" width="360" height="220">
  <defs>
    <linearGradient id="g2" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#1e293b"/>
      <stop offset="100%" stop-color="#0f766e"/>
    </linearGradient>
  </defs>
  <rect width="360" height="220" rx="16" fill="url(#g2)"/>
  <rect x="78" y="42" width="204" height="122" rx="12" fill="#0f172a" stroke="#5eead4" stroke-width="2"/>
  <rect x="94" y="60" width="90" height="12" rx="4" fill="#5eead4" opacity="0.85"/>
  <rect x="94" y="82" width="170" height="8" rx="4" fill="#cbd5e1" opacity="0.5"/>
  <rect x="94" y="98" width="145" height="8" rx="4" fill="#cbd5e1" opacity="0.5"/>
  <rect x="94" y="114" width="160" height="8" rx="4" fill="#5eead4" opacity="0.45"/>
  <circle cx="242" cy="136" r="14" fill="#2dd4bf"/>
  <path d="M237 136 L241 140 L248 132" fill="none" stroke="#0f172a" stroke-width="2.5" stroke-linecap="round"/>
  <text x="180" y="202" text-anchor="middle" fill="#99f6e4" font-family="Segoe UI, Arial, sans-serif" font-size="14" font-weight="700" letter-spacing="1.5">ADMIN • MENU &amp; STOK</text>
</svg>');

$imgKasir = makeImg('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 360 220" width="360" height="220">
  <defs>
    <linearGradient id="g3" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#451a03"/>
      <stop offset="100%" stop-color="#b45309"/>
    </linearGradient>
  </defs>
  <rect width="360" height="220" rx="16" fill="url(#g3)"/>
  <rect x="115" y="45" width="130" height="72" rx="10" fill="#fef3c7" stroke="#fde68a" stroke-width="2"/>
  <rect x="129" y="59" width="102" height="44" rx="5" fill="#292524"/>
  <text x="180" y="86" text-anchor="middle" fill="#fbbf24" font-family="Segoe UI, Arial, sans-serif" font-size="15" font-weight="700">POS • NOTA</text>
  <rect x="102" y="124" width="156" height="42" rx="8" fill="#fffbeb"/>
  <rect x="116" y="135" width="22" height="8" rx="2" fill="#d97706"/>
  <rect x="145" y="135" width="22" height="8" rx="2" fill="#d97706"/>
  <rect x="174" y="135" width="22" height="8" rx="2" fill="#d97706"/>
  <rect x="203" y="135" width="41" height="8" rx="2" fill="#92400e"/>
  <rect x="116" y="149" width="22" height="8" rx="2" fill="#f59e0b"/>
  <rect x="145" y="149" width="22" height="8" rx="2" fill="#f59e0b"/>
  <rect x="174" y="149" width="22" height="8" rx="2" fill="#f59e0b"/>
  <rect x="203" y="149" width="41" height="8" rx="2" fill="#15803d"/>
  <text x="180" y="202" text-anchor="middle" fill="#fde68a" font-family="Segoe UI, Arial, sans-serif" font-size="14" font-weight="700" letter-spacing="1.5">KASIR • TRANSAKSI</text>
</svg>');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pilih Peran Login - Kedai Kopi Senja</title>
  <style>
    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: "Segoe UI", Arial, sans-serif;
      background:
        radial-gradient(circle at 12% 12%, rgba(180, 83, 9, 0.14), transparent 35%),
        radial-gradient(circle at 88% 85%, rgba(15, 118, 110, 0.12), transparent 40%),
        #f6efe6;
      color: #231712;
      padding: 28px 18px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      width: 100%;
      max-width: 980px;
    }

    .header {
      text-align: center;
      margin-bottom: 24px;
    }

    .kicker {
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: #9c5726;
    }

    h1 {
      margin: 6px 0 6px;
      font-size: 30px;
      color: #2b1810;
    }

    .subtitle {
      margin: 0;
      color: #6e5c52;
      font-size: 14px;
    }

    .role-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 18px;
    }

    .role-card {
      background: #ffffff;
      border: 2px solid #e5d8c8;
      border-radius: 18px;
      padding: 14px;
      cursor: pointer;
      transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
      text-align: left;
    }

    .role-card:hover {
      transform: translateY(-4px);
      border-color: #9c5726;
      box-shadow: 0 14px 30px rgba(43, 24, 16, 0.12);
    }

    .role-card.active {
      border-color: #2b1810;
      box-shadow: 0 16px 34px rgba(43, 24, 16, 0.18);
      background: #fffcf8;
    }

    .role-card img {
      width: 100%;
      height: 155px;
      object-fit: cover;
      border-radius: 12px;
      display: block;
    }

    .role-title {
      margin: 12px 0 4px;
      font-size: 18px;
      font-weight: 700;
      color: #2b1810;
    }

    .role-desc {
      margin: 0;
      font-size: 13px;
      color: #6e5c52;
      line-height: 1.45;
    }

    .login-box {
      display: none;
      margin-top: 24px;
      max-width: 460px;
      margin-left: auto;
      margin-right: auto;
      background: #ffffff;
      border: 1px solid #e5d8c8;
      border-radius: 18px;
      padding: 26px;
      box-shadow: 0 18px 40px rgba(43, 24, 16, 0.12);
      animation: fadeUp 0.25s ease;
    }

    .login-box.show {
      display: block;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .active-role-badge {
      display: inline-block;
      background: #f3e4d3;
      color: #5c3012;
      font-weight: 700;
      font-size: 12px;
      padding: 5px 11px;
      border-radius: 999px;
      margin-bottom: 10px;
    }

    .login-box h2 {
      margin: 0 0 16px;
      font-size: 22px;
      color: #2b1810;
    }

    .field {
      margin-bottom: 14px;
    }

    label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 6px;
      color: #2b1810;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 11px 13px;
      border-radius: 10px;
      border: 1px solid #d9c7b2;
      font-size: 14px;
      background: #fcfaf7;
    }

    input:focus {
      outline: none;
      border-color: #9c5726;
      background: #fff;
    }

    .btn-submit {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 10px;
      background: linear-gradient(135deg, #9c5726, #2b1810);
      color: #fff;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
    }

    .error-box {
      background: #fdecec;
      color: #a61b1b;
      border: 1px solid #f5c2c2;
      padding: 10px 12px;
      border-radius: 10px;
      font-size: 13px;
      margin: 16px auto 0;
      max-width: 460px;
    }

    .demo-hint {
      margin-top: 12px;
      font-size: 12px;
      color: #6e5c52;
    }

    .footer-link {
      text-align: center;
      margin-top: 22px;
    }

    .footer-link a {
      color: #7a4119;
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
    }

    @media (max-width: 760px) {
      .role-grid {
        grid-template-columns: 1fr;
        max-width: 380px;
        margin: 0 auto;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="kicker">Kedai Kopi Senja • Pertemuan 14</div>
      <h1>Pilih Gambar Peran untuk Login</h1>
      <p class="subtitle">Klik gambar Owner, Admin, atau Kasir terlebih dahulu untuk memunculkan form username &amp; password.</p>
    </div>

    <div class="role-grid">
      <div class="role-card" data-role="Owner" data-username="owner" onclick="pilihPeran(this)">
        <img src="<?= $imgOwner ?>" alt="Gambar Owner">
        <div class="role-title">Owner</div>
        <p class="role-desc">Pantau laporan penjualan, omzet, kelola menu, dan akses operasional penuh.</p>
      </div>

      <div class="role-card" data-role="Admin" data-username="admin" onclick="pilihPeran(this)">
        <img src="<?= $imgAdmin ?>" alt="Gambar Admin">
        <div class="role-title">Admin</div>
        <p class="role-desc">Kelola daftar menu, harga, stok barang, upload gambar, dan data transaksi.</p>
      </div>

      <div class="role-card" data-role="Kasir" data-username="kasir" onclick="pilihPeran(this)">
        <img src="<?= $imgKasir ?>" alt="Gambar Kasir">
        <div class="role-title">Kasir</div>
        <p class="role-desc">Proses pesanan pelanggan multi-item, validasi stok otomatis, dan cetak nota.</p>
      </div>
    </div>

    <?php if ($error): ?>
      <div class="error-box"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="login-box <?= ($error || $lastRole !== '') ? 'show' : '' ?>" id="loginBox">
      <div class="active-role-badge" id="roleBadge">
        Peran Terpilih: <?= htmlspecialchars($lastRole ?: 'Kasir') ?>
      </div>
      <h2>Form Login</h2>

      <form method="POST" autocomplete="off">
        <input type="hidden" name="selected_role" id="selectedRole" value="<?= htmlspecialchars($lastRole) ?>">

        <div class="field">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?= htmlspecialchars($lastUsername) ?>" required>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Masukkan password (contoh: 123456)" required>
        </div>

        <button type="submit" class="btn-submit">Masuk</button>
      </form>

      <div class="demo-hint">
        Password akun saat ini: <code>123456</code> (username: <code>owner</code>, <code>admin</code>, atau <code>kasir</code>).
      </div>
    </div>

    <div class="footer-link">
      <a href="../index.html">&larr; Kembali ke Portal Tugas</a>
    </div>
  </div>

  <script>
    function pilihPeran(card) {
      document.querySelectorAll('.role-card').forEach(el => el.classList.remove('active'));
      card.classList.add('active');

      const role = card.dataset.role;
      const username = card.dataset.username;

      document.getElementById('selectedRole').value = role;
      document.getElementById('roleBadge').textContent = 'Peran Terpilih: ' + role;
      document.getElementById('username').value = username;

      const box = document.getElementById('loginBox');
      box.classList.add('show');
      box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

      setTimeout(() => {
        document.getElementById('password').focus();
      }, 150);
    }

    <?php if ($lastRole !== ''): ?>
    (function() {
      const savedCard = document.querySelector('.role-card[data-role="<?= htmlspecialchars($lastRole, ENT_QUOTES) ?>"]');
      if (savedCard) savedCard.classList.add('active');
    })();
    <?php endif; ?>
  </script>
</body>
</html>