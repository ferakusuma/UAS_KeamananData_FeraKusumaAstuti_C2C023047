<?php
session_start();

// Generate CSRF token jika belum ada
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Cek apakah user sudah login
$isLoggedIn = isset($_SESSION['user_id']) && isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UAS Keamanan Data - Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', 'Times New Roman', serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            padding: 30px 40px;
            margin-bottom: 30px;
            text-align: center;
        }

        .logo-section {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 3px solid #1e3c72;
        }

        .header h1 {
            color: #1e3c72;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .header .subtitle {
            color: #666;
            font-size: 16px;
            font-style: italic;
            margin-bottom: 5px;
        }

        .header .tagline {
            color: #1e3c72;
            font-size: 18px;
            font-weight: 600;
            margin-top: 15px;
            padding: 12px 20px;
            background: #e7f3ff;
            border-radius: 8px;
            display: inline-block;
        }

        /* User Info */
        .user-info {
            background: #d4edda;
            border-left: 5px solid #28a745;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
        }

        .user-info strong {
            color: #155724;
            font-size: 16px;
        }

        .logout-btn {
            display: inline-block;
            margin-left: 15px;
            padding: 8px 20px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .menu-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
            padding: 30px;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(30, 60, 114, 0.4);
        }



        .menu-title {
            color: #1e3c72;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 12px;
            text-align: center;
        }

        .menu-description {
            color: #666;
            font-size: 14px;
            text-align: center;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .menu-badge {
            display: inline-block;
            padding: 5px 12px;
            background: #1e3c72;
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }

        .menu-badge.vulnerable {
            background: #dc3545;
        }

        .menu-badge.secure {
            background: #28a745;
        }

        /* Section Headers */
        .section-header {
            background: #ffffff;
            border-radius: 8px;
            padding: 15px 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .section-header h2 {
            color: #1e3c72;
            font-size: 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Info Box */
        .info-box {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
            padding: 30px;
            margin-bottom: 30px;
        }

        .info-box h3 {
            color: #1e3c72;
            font-size: 20px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }

        .info-box ul {
            list-style: disc;
            padding-left: 25px;
        }

        .info-box li {
            padding: 10px 0;
            color: #333;
            font-size: 15px;
            line-height: 1.6;
            border-bottom: 1px solid #f0f0f0;
        }

        <div class="info-box li:before {
            content: "";
            margin-right: 0;
        }

        /* Footer */
        .footer {
            background: #ffffff;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
        }

        .footer p {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .footer .credits {
            color: #1e3c72;
            font-weight: 600;
            font-size: 15px;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 28px;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            .logo-section {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo-section">
                <h1>UAS Keamanan Data</h1>
                <p class="subtitle">Demonstrasi Vulnerabilities & Security Implementation</p>
            </div>
            <div class="tagline">
                Learning Security by Breaking & Fixing
            </div>
        </div>

        <!-- User Info (jika sudah login) -->
        <?php if ($isLoggedIn): ?>
            <div class="user-info">
                <strong>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</strong>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        <?php endif; ?>

        <!-- Section: Modul Rentan (Vulnerable) -->
        <div class="section-header">
            <h2>Modul Rentan (Vulnerable Version)</h2>
        </div>

        <div class="menu-grid">
            <a href="vulnerable/login.php" class="menu-card">
                <div class="menu-title">Login Vulnerable</div>
                <div class="menu-description">
                    Form login tanpa enkripsi password dan proteksi keamanan
                </div>
                <div class="menu-badge vulnerable">Vulnerable</div>
            </a>

            <a href="vulnerable/komentar.php" class="menu-card">
                <div class="menu-title">Komentar Vulnerable</div>
                <div class="menu-description">
                    Form komentar tanpa sanitasi input (rentan XSS dan tanpa CSRF)
                </div>
                <div class="menu-badge vulnerable">Vulnerable</div>
            </a>

            <a href="vulnerable/view.php" class="menu-card">
                <div class="menu-title">File Viewer Vulnerable</div>
                <div class="menu-description">
                    Sistem file viewer tanpa validasi ketat (rentan LFI/Path Traversal)
                </div>
                <div class="menu-badge vulnerable">Vulnerable</div>
            </a>
        </div>

        <!-- Section: Modul Aman (Secure) -->
        <div class="section-header">
            <h2>Modul Aman (Secure Version)</h2>
        </div>

        <div class="menu-grid">
            <a href="secure/login.php" class="menu-card">
                <div class="menu-title">Login Secure</div>
                <div class="menu-description">
                    Login dengan bcrypt hashing, CSRF token, rate limiting, dan UUID session
                </div>
                <div class="menu-badge secure">Secure</div>
            </a>

            <a href="secure/komentar.php" class="menu-card">
                <div class="menu-title">Komentar Secure</div>
                <div class="menu-description">
                    Form komentar dengan XSS protection, CSRF token, rate limiting, dan UUID
                </div>
                <div class="menu-badge secure">Secure</div>
            </a>

            <a href="secure/view.php" class="menu-card">
                <div class="menu-title">File Viewer Secure</div>
                <div class="menu-description">
                    File viewer dengan UUID mapping, whitelist, dan realpath validation
                </div>
                <div class="menu-badge secure">Secure</div>
            </a>
        </div>

        <!-- Info Box -->
        <div class="info-box">
            <h3>📊 Tentang Proyek UAS</h3>
            <ul>
                <li>Demonstrasi kerentanan keamanan web yang umum terjadi</li>
                <li>Implementasi best practices untuk mengamankan aplikasi web</li>
                <li>Perbandingan langsung antara kode vulnerable dan secure</li>
                <li>Pembelajaran praktis tentang OWASP Top 10 vulnerabilities</li>
                <li>Penerapan teknik defensive programming</li>
                <li>Studi kasus real-world security issues</li>
            </ul>
        </div>

        <div class="info-box">
            <h3>🔐 Fitur Keamanan yang Diterapkan (Versi Secure)</h3>
            <ul>
                <li>Password Hashing dengan Bcrypt (cost factor 10)</li>
                <li>CSRF Token Protection untuk semua form</li>
                <li>Rate Limiting untuk mencegah brute force attack</li>
                <li>Input Validation & Sanitization (XSS Protection)</li>
                <li>Whitelist System untuk kontrol akses resource</li>
                <li>UUID untuk identifikasi session dan resource yang aman</li>
                <li>Realpath Validation untuk mencegah path traversal</li>
                <li>Session Management yang aman</li>
            </ul>
        </div>

        <div class="info-box">
            <h3>📁 Struktur Folder Proyek</h3>
            <ul>
                <li><strong>vulnerable/</strong> - Folder berisi modul dengan kerentanan keamanan</li>
                <li><strong>secure/</strong> - Folder berisi modul dengan implementasi keamanan lengkap</li>
                <li><strong>vulnerable/files/</strong> - Storage untuk file yang diakses oleh file viewer vulnerable</li>
                <li><strong>index.php</strong> - Halaman dashboard utama (file ini)</li>
                <li><strong>logout.php</strong> - Script untuk logout user</li>
            </ul>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p class="credits">UAS Keamanan Data - Web Security Project</p>
            <p>Demonstrasi Vulnerable vs Secure Code Implementation</p>
            <p>© 2024 Web Security Learning. All rights reserved.</p>
        </div>
    </div>
</body>
</html>