<?php
session_start();

// Inisialisasi array komentar di session jika belum ada
if (!isset($_SESSION['comments'])) {
    $_SESSION['comments'] = [];
}

$message = '';
$messageType = '';

if ($_POST && isset($_POST['komentar'])) {
    $komentar = trim($_POST['komentar']);
    
    if (!empty($komentar)) {
        // Sanitasi input untuk keamanan
        $cleanComment = htmlspecialchars($komentar, ENT_QUOTES, 'UTF-8');
        
        // Simpan komentar dengan timestamp
        $_SESSION['comments'][] = [
            'text' => $cleanComment,
            'time' => date('d M Y, H:i')
        ];
        
        $message = "Komentar Anda berhasil dikirim!";
        $messageType = 'success';
    } else {
        $message = "Komentar tidak boleh kosong!";
        $messageType = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kotak Komentar - Klasik Elegan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', 'Palatino', serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
        }

        .comment-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            padding: 40px;
            margin-bottom: 30px;
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 3px solid #1e3c72;
        }

        .header-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .header h1 {
            color: #1e3c72;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }

        .header p {
            color: #777;
            font-size: 15px;
            font-style: italic;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 15px;
            animation: slideDown 0.4s ease;
            border-left: 5px solid;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #28a745;
            color: #155724;
        }

        .alert-error {
            background-color: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            color: #333;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 12px;
            letter-spacing: 0.3px;
        }

        textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            font-family: 'Georgia', serif;
            transition: all 0.3s ease;
            background: #fafafa;
            resize: vertical;
            min-height: 120px;
        }

        textarea:focus {
            outline: none;
            border-color: #1e3c72;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(30, 60, 114, 0.1);
        }

        textarea::placeholder {
            color: #999;
            font-style: italic;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-family: 'Georgia', serif;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #162d5a 0%, #1e3c72 100%);
            box-shadow: 0 6px 20px rgba(30, 60, 114, 0.4);
            transform: translateY(-2px);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .comments-section {
            margin-top: 40px;
        }

        .section-title {
            color: #333;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e8e8e8;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .comment-count {
            background: #1e3c72;
            color: white;
            font-size: 14px;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        .comment-item {
            background: #f8f9fa;
            border-left: 4px solid #1e3c72;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .comment-item:hover {
            background: #f0f1f5;
            box-shadow: 0 4px 12px rgba(30, 60, 114, 0.15);
            transform: translateX(5px);
        }

        .comment-text {
            color: #333;
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 10px;
        }

        .comment-time {
            color: #999;
            font-size: 13px;
            font-style: italic;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 15px;
            opacity: 0.3;
        }

        .empty-state p {
            font-size: 16px;
            font-style: italic;
        }

        .footer-text {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e8e8e8;
            color: #999;
            font-size: 12px;
            font-style: italic;
        }

        .char-counter {
            text-align: right;
            color: #999;
            font-size: 13px;
            margin-top: 8px;
        }

        @media (max-width: 768px) {
            .comment-card {
                padding: 30px 25px;
            }

            .header h1 {
                font-size: 26px;
            }

            textarea {
                min-height: 100px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="comment-card">
            <div class="header">
                <div class="header-icon">💬</div>
                <h1>Kotak Komentar</h1>
                <p>Sampaikan pendapat dan komentar Anda dengan sopan</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="commentForm">
                <div class="form-group">
                    <label for="komentar">Tulis Komentar Anda</label>
                    <textarea 
                        id="komentar" 
                        name="komentar" 
                        placeholder="Tuliskan komentar Anda di sini..."
                        maxlength="500"
                        required
                    ></textarea>
                    <div class="char-counter">
                        <span id="charCount">0</span>/500 karakter
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    Kirim Komentar
                </button>
            </form>

            <div class="footer-text">
                Komentar Anda akan ditampilkan di bawah formulir ini
            </div>
        </div>

        <?php if (!empty($_SESSION['comments'])): ?>
            <div class="comment-card">
                <div class="comments-section">
                    <h2 class="section-title">
                        Komentar Terbaru
                        <span class="comment-count"><?php echo count($_SESSION['comments']); ?></span>
                    </h2>

                    <?php 
                    // Tampilkan komentar terbaru di atas
                    $reversedComments = array_reverse($_SESSION['comments']);
                    foreach ($reversedComments as $comment): 
                    ?>
                        <div class="comment-item">
                            <div class="comment-text">
                                "<?php echo $comment['text']; ?>"
                            </div>
                            <div class="comment-time">
                                🕒 <?php echo $comment['time']; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="comment-card">
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <p>Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Character counter
        const textarea = document.getElementById('komentar');
        const charCount = document.getElementById('charCount');

        textarea.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });

        // Auto-focus pada textarea setelah submit berhasil
        <?php if ($messageType === 'success'): ?>
            setTimeout(() => {
                textarea.value = '';
                charCount.textContent = '0';
            }, 100);
        <?php endif; ?>
    </script>
</body>
</html>