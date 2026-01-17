<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Komentar - Klasik Elegan</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 500px;
            padding: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #1e3c72;
        }

        .header h1 {
            color: #1e3c72;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .header p {
            color: #777;
            font-size: 14px;
            font-style: italic;
        }

        .result-box {
            background: #f0f4f8;
            border-left: 5px solid #1e3c72;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            animation: slideDown 0.4s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .result-label {
            color: #1e3c72;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .result-text {
            color: #333;
            font-size: 16px;
            line-height: 1.6;
            word-wrap: break-word;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            color: #333;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 10px;
            letter-spacing: 0.3px;
        }

        input[type="text"] {
            width: 100%;
            padding: 14px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            font-family: 'Georgia', serif;
            transition: all 0.3s ease;
            background: #fafafa;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #1e3c72;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(30, 60, 114, 0.1);
        }

        input[type="text"]::placeholder {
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

        .footer-text {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e8e8e8;
            color: #999;
            font-size: 12px;
            font-style: italic;
        }

        @media (max-width: 480px) {
            .container {
                padding: 30px 25px;
            }

            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Form Komentar</h1>
            <p>Sampaikan komentar Anda</p>
        </div>

        <?php
        if ($_POST && !empty($_POST['komentar'])) {
            echo '<div class="result-box">';
            echo '<div class="result-label">Komentar Anda:</div>';
            echo '<div class="result-text">' . htmlspecialchars($_POST['komentar'], ENT_QUOTES, 'UTF-8') . '</div>';
            echo '</div>';
        }
        ?>

        <form method="POST">
            <div class="form-group">
                <label for="komentar">Komentar</label>
                <input 
                    type="text" 
                    id="komentar" 
                    name="komentar" 
                    placeholder="Tuliskan komentar Anda di sini..."
                    required
                >
            </div>

            <button type="submit" class="btn-submit">Kirim</button>
        </form>

        <div class="footer-text">
            © 2024 Form Komentar. All rights reserved.
        </div>
    </div>
</body>
</html>