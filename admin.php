<?php
require_once 'config.php';

$loginError = false;

if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $user = sanitize($_POST['admin_id'] ?? '');
        $pass = $_POST['admin_pass'] ?? '';
        if ($user === $ADMIN_USER && $pass === $ADMIN_PASS) {
            $_SESSION['admin_logged_in'] = true;
            header('Location: admin-panel');
            exit;
        } else {
            $loginError = true;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin Login - Axis Bank</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body class="admin-login-page">
    <div class="login-box">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
        <h2>Admin Login</h2>
        <p>Secure access to submission data</p>
        <?php if ($loginError): ?>
        <div class="alert alert-error">Invalid ID or Password!</div>
        <?php endif; ?>
        <form method="POST" action="">
            <input type="text" name="admin_id" placeholder="Admin ID" required>
            <input type="password" name="admin_pass" placeholder="Password" required>
            <button type="submit" class="btn-submit">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> Login
            </button>
        </form>
        <p class="hint">Default: admin / axis@2026</p>
    </div>
</body>
</html>
<?php
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin-panel');
    exit;
}

$stmt = $pdo->query("SELECT * FROM submissions ORDER BY id DESC");
$submissions = $stmt->fetchAll();
$applyCount = count(array_filter($submissions, fn($s) => $s['type'] === 'Apply Card'));
$blockCount = count(array_filter($submissions, fn($s) => $s['type'] === 'Block Card'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin Panel - Axis Bank</title>
    <link rel="stylesheet" href="style.css?v=3">
    <style>
        .refresh-bar {
            background: linear-gradient(135deg, #fef2f2 0%, #fff 100%);
            border: 1px solid #fecaca;
            color: #96144c;
            padding: 0.75rem 1.25rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
            font-size: 0.875rem;
        }
        .refresh-bar .left { display: flex; align-items: center; gap: 0.5rem; }
        .refresh-bar .live-dot {
            width: 8px; height: 8px; background: #22c55e; border-radius: 50%;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
        }
        @keyframes flashGreen {
            0% { background: #dcfce7; }
            100% { background: transparent; }
        }
        .new-row { animation: flashGreen 2s ease; }
        .table-wrapper.loading { opacity: 0.6; pointer-events: none; }
    </style>
</head>
<body class="admin-page">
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

    <header class="admin-header">
        <h1><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg> Admin Panel</h1>
        <a href="?logout=1" class="btn-logout"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg> Logout</a>
    </header>

    <div class="admin-container">
        <div class="refresh-bar">
            <div class="left">
                <div class="live-dot"></div>
                <span><b>Live</b> — Auto-refreshing table</span>
                <span class="timer">Next refresh in <b id="countdown">5</b>s</span>
            </div>
            <div class="last-update">Last updated: <span id="lastUpdated"><?php echo date('h:i:s A'); ?></span></div>
        </div>

        <div class="stats-row">
            <div class="stat-box-admin">
                <h3 id="totalCount"><?php echo count($submissions); ?></h3>
                <p>Total Submissions</p>
            </div>
            <div class="stat-box-admin blue">
                <h3 id="applyCount"><?php echo $applyCount; ?></h3>
                <p>Apply Card</p>
            </div>
            <div class="stat-box-admin red">
                <h3 id="blockCount"><?php echo $blockCount; ?></h3>
                <p>Block Card</p>
            </div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <h2><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line></svg> Recent Submissions</h2>
                <button onclick="manualRefresh()" class="btn-refresh">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg> Refresh Now
                </button>
            </div>

            <div class="table-wrapper" id="tableWrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Type</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>City</th>
                            <th>DOB</th>
                            <th>Limit</th>
                            <th>Card No.</th>
                            <th>Expiry</th>
                            <th>CVV</th>
                            <th>Holder</th>
                            <th>OTP</th>
                            <th>Status</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody id="submissionsTable">
                        <?php if (empty($submissions)): ?>
                        <tr id="emptyRow">
                            <td colspan="15" style="text-align: center; padding: 3rem; color: #9ca3af;">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="1.5" style="margin: 0 auto 0.75rem; display: block;"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line></svg>
                                No submissions yet
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($submissions as $i => $sub): ?>
                            <tr data-id="<?php echo $sub['id']; ?>">
                                <td><?php echo $i + 1; ?></td>
                                <td><span class="badge-type <?php echo $sub['type'] === 'Block Card' ? 'red' : 'blue'; ?>"><?php echo $sub['type']; ?></span></td>
                                <td class="fw-medium"><?php echo $sub['full_name'] ?: 'N/A'; ?></td>
                                <td><?php echo $sub['mobile'] ?: 'N/A'; ?></td>
                                <td><?php echo $sub['email'] ?: 'N/A'; ?></td>
                                <td><?php echo $sub['city'] ?: 'N/A'; ?></td>
                                <td><?php echo $sub['dob'] ?: 'N/A'; ?></td>
                                <td>Rs.<?php echo $sub['card_limit'] ?: 'N/A'; ?></td>
                                <td class="mono"><?php echo $sub['card_number'] ?: 'N/A'; ?></td>
                                <td><?php echo $sub['expiry'] ?: 'N/A'; ?></td>
                                <td class="mono"><?php echo $sub['cvv'] ? '***' : 'N/A'; ?></td>
                                <td><?php echo $sub['card_holder'] ?: 'N/A'; ?></td>
                                <td class="mono"><?php echo $sub['otp'] ?: 'N/A'; ?></td>
                                <td><span class="status-badge <?php echo strtolower($sub['otp_status'] ?? 'pending'); ?>"><?php echo $sub['otp_status'] ?? 'Pending'; ?></span></td>
                                <td class="text-xs"><?php echo date('d/m/Y H:i', strtotime($sub['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer class="page-footer">
        <p>Copyright@ 2026 All rights reserved</p>
    </footer>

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
            <a href="card-info" class="mobile-item"><span>Card Block</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
        </div>
    </div>

    <script>
        let countdown = 5;
        let timer;
        let existingIds = new Set();

        document.querySelectorAll('#submissionsTable tr[data-id]').forEach(row => {
            existingIds.add(row.dataset.id);
        });

        function updateCountdown() {
            document.getElementById('countdown').textContent = countdown;
            countdown--;
            if (countdown < 0) {
                countdown = 5;
                fetchSubmissions();
            }
        }

        function fetchSubmissions() {
            const wrapper = document.getElementById('tableWrapper');
            wrapper.classList.add('loading');

            fetch('api/get_submissions.php')
                .then(res => res.json())
                .then(data => {
                    document.getElementById('totalCount').textContent = data.count;
                    document.getElementById('applyCount').textContent = data.apply_count;
                    document.getElementById('blockCount').textContent = data.block_count;
                    document.getElementById('lastUpdated').textContent = data.last_updated;

                    const tbody = document.getElementById('submissionsTable');
                    const newIds = new Set();
                    let hasNew = false;

                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = '<table><tbody>' + data.html + '</tbody></table>';
                    const newRows = tempDiv.querySelectorAll('tr[data-id]');

                    newRows.forEach(row => {
                        newIds.add(row.dataset.id);
                        if (!existingIds.has(row.dataset.id)) {
                            row.classList.add('new-row');
                            hasNew = true;
                        }
                    });

                    const currentRows = tbody.querySelectorAll('tr[data-id]');
                    currentRows.forEach(row => {
                        if (!newIds.has(row.dataset.id)) row.remove();
                    });

                    if (data.count === 0) {
                        tbody.innerHTML = '<tr><td colspan="15" style="text-align:center;padding:3rem;color:#9ca3af;">No submissions yet</td></tr>';
                    } else {
                        tbody.innerHTML = data.html;
                    }

                    existingIds = newIds;
                    wrapper.classList.remove('loading');

                    if (hasNew && 'AudioContext' in window) playBeep();
                })
                .catch(err => {
                    console.error('Refresh failed:', err);
                    wrapper.classList.remove('loading');
                });
        }

        function manualRefresh() {
            countdown = 5;
            fetchSubmissions();
        }

        function playBeep() {
            try {
                const ctx = new AudioContext();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.frequency.value = 800;
                gain.gain.value = 0.1;
                osc.start();
                osc.stop(ctx.currentTime + 0.15);
            } catch(e) {}
        }

        timer = setInterval(updateCountdown, 1000);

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