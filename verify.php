<?php
require_once 'config.php';

$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = sanitize($_POST['otp'] ?? '');

    if (strlen($otp) === 6) {
        $stmt = $pdo->prepare("UPDATE submissions SET otp = ?, otp_status = 'Invalid' ORDER BY id DESC LIMIT 1");
        $stmt->execute([$otp]);
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Verify OTP - Axis Bank</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body class="page-apply">
    <div class="mobile-header">
        <button class="hamburger" onclick="openMobileMenu()">
            <span></span><span></span><span></span>
        </button>
        <a href="./" class="mobile-logo">
            <img src="logo-white.png" alt="Axis Bank" height="32">
        </a>
        <div class="mobile-header-right">
            <a href="#" class="mobile-search-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </a>
        </div>
    </div>

    <div class="top-bar desktop-only">
        <div class="top-bar-inner">
            <div class="top-links">
                <a href="#" class="active">Personal</a>
                <a href="#">Business</a>
                <a href="#">NRI</a>
                <a href="#">Private Banking</a>
                <a href="#">Burgundy</a>
                <a href="#">Priority</a>
                <a href="#">Corporate</a>
                <a href="#">Agri</a>
                <a href="#">Gift City</a>
                <a href="#">dil se open</a>
            </div>
            <div class="top-right">
                <a href="#">About Us</a>
                <a href="#">Eng ▼</a>
                <a href="#"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg></a>
                <a href="#"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg></a>
                <a href="#"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></a>
                <a href="#" class="btn-login">Login ▼</a>
            </div>
        </div>
    </div>

    <header class="main-header desktop-only">
        <div class="header-inner">
            <a href="./" class="logo-main">
                <img src="logo-white.png" alt="Axis Bank" height="36">
            </a>
            <div class="search-box">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input type="text" placeholder="What are you looking for today?">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"></path><path d="M19 10v2a7 7 0 0 1-14 0v-2"></path><line x1="12" y1="19" x2="12" y2="23"></line><line x1="8" y1="23" x2="16" y2="23"></line></svg>
            </div>
            <div class="header-actions">
                <a href="#">Support</a>
                <a href="#">Lodge a Complaint</a>
                <a href="#" class="btn-outline-header">Open Digital A/C</a>
            </div>
        </div>
    </header>

    <nav class="main-nav">
        <div class="nav-inner">
            <a href="apply" class="nav-item">Apply Card</a>
            <a href="apply" class="nav-item">Card Activation</a>
            <a href="card-info" class="nav-item">Card Block</a>
            <a href="apply" class="nav-item">Limit Increase</a>
        </div>
    </nav>

    <div class="form-container">
        <div class="progress-steps">
            <div class="step done"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg> Apply</div>
            <div class="line done"></div>
            <div class="step done"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg> Card</div>
            <div class="line done"></div>
            <div class="step active"><span>3</span> Verify</div>
        </div>

        <div class="form-card">
            <div class="form-header">Enter the 6-digit code to continue</div>

            <?php if ($error): ?>
            <div class="alert alert-error">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                Invalid OTP. Please resend and try again.
            </div>
            <?php endif; ?>

            <form method="POST" action="">
                <label class="otp-label">Enter 6-digit code</label>
                <div class="otp-inputs">
                    <input type="tel" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-box" name="otp1">
                    <input type="tel" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-box" name="otp2">
                    <input type="tel" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-box" name="otp3">
                    <input type="tel" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-box" name="otp4">
                    <input type="tel" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-box" name="otp5">
                    <input type="tel" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-box" name="otp6">
                </div>
                <input type="hidden" name="otp" id="fullOtp">

                <div class="timer-text">
                    <span id="timer">Resend code in <b>175s</b></span>
                </div>

                <div class="form-buttons">
                    <a href="card-info" class="btn-outline-sm">Back</a>
                    <button type="submit" class="btn-submit" id="verifyBtn" disabled>Verify</button>
                </div>
            </form>
        </div>
    </div>

    <footer class="page-footer">
        <p>Copyright@ 2026 All rights reserved</p>
    </footer>

    <script>
        const boxes = document.querySelectorAll('.otp-box');
        const fullOtp = document.getElementById('fullOtp');
        const verifyBtn = document.getElementById('verifyBtn');

        boxes.forEach((box, i) => {
            box.addEventListener('input', function() {
                if (this.value && i < boxes.length - 1) boxes[i + 1].focus();
                updateOtp();
            });
            box.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && !this.value && i > 0) boxes[i - 1].focus();
            });
            box.addEventListener('paste', function(e) {
                e.preventDefault();
                const pasted = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
                pasted.split('').forEach((digit, j) => { if (boxes[j]) boxes[j].value = digit; });
                updateOtp();
                boxes[Math.min(pasted.length, 5)]?.focus();
            });
        });

        function updateOtp() {
            const otp = Array.from(boxes).map(b => b.value).join('');
            fullOtp.value = otp;
            verifyBtn.disabled = otp.length !== 6;
        }

        let t = 175;
        const timerEl = document.getElementById('timer');
        setInterval(() => {
            t--;
            if (t <= 0) timerEl.innerHTML = '<a href="#" onclick="location.reload()" style="color:#96144c;font-weight:600;">Resend Code</a>';
            else timerEl.innerHTML = 'Resend code in <b>' + t + 's</b>';
        }, 1000);
    </script>

    <div class="mobile-overlay" id="mobileOverlay" onclick="closeMobileMenu()"></div>
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-header">
            <img src="logo-white.png" alt="Axis Bank" height="32">
            <button class="mobile-close" onclick="closeMobileMenu()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="mobile-tabs">
            <a href="#" class="active">Personal</a>
            <a href="#">Business</a>
            <a href="#">NRI</a>
        </div>
        <div class="mobile-items">
            <a href="apply" class="mobile-item"><span>Apply Card</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
            <a href="apply" class="mobile-item"><span>Card Activation</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
            <a href="card-info" class="mobile-item"><span>Card Block</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
            <a href="apply" class="mobile-item"><span>Limit Increase</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
        </div>
    </div>

    <script>
        function openMobileMenu() {
            document.getElementById('mobileMenu').classList.add('active');
            document.getElementById('mobileOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function closeMobileMenu() {
            document.getElementById('mobileMenu').classList.remove('active');
            document.getElementById('mobileOverlay').classList.remove('active');
            document.body.style.overflow = '';
        }
    </script>
</body>
</html>