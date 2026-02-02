<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome | Book & Author System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .welcome {
            height: 100vh;
            background: linear-gradient(135deg, #1d2671, #c33764);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .arrow {
            margin-top: 40px;
            font-size: 40px;
            animation: bounce 1.5s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        /* Footer */
        .footer {
            position: absolute;
            bottom: 15px;
            font-size: 14px;
            opacity: 0.85;
        }

        .footer a {
            color: #fff;
            text-decoration: underline;
        }

        .footer a:hover {
            opacity: 1;
        }
    </style>
</head>
<body>

<div class="welcome">
    <h1>Book & Author Management</h1>

    <div class="arrow">⬆️ Swipe Up</div>

    <div class="footer">
        Developed by <b>Aiswarya R</b> |
        <a href="https://github.com/AiswaryaR-gokul" target="_blank">
            GitHub
        </a>
    </div>
</div>

<script>
    let scrolled = false;

    window.addEventListener('wheel', () => {
        if (!scrolled) {
            scrolled = true;
            window.location.href = "{{ route('dashboard') }}";
        }
    });

    // Mobile swipe
    let touchStartY = 0;
    window.addEventListener('touchstart', e => {
        touchStartY = e.touches[0].clientY;
    });

    window.addEventListener('touchend', e => {
        if (touchStartY - e.changedTouches[0].clientY > 50) {
            window.location.href = "{{ route('dashboard') }}";
        }
    });
</script>

</body>
</html>
