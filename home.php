<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="description" content="Axis Bank - India's leading private sector bank offering banking, credit cards, loans and more.">
    <title>Axis Bank - Banking Services</title>
    <link rel="stylesheet" href="style.css?v=3">
    <link rel="icon" type="image/png" href="logo-white.png">
</head>
<body>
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
            <a href="services/apply" class="nav-item">Apply Card</a>
            <a href="services/apply" class="nav-item">Card Activation</a>
            <a href="services/card-info" class="nav-item">Card Block</a>
            <a href="services/apply" class="nav-item">Limit Increase</a>
        </div>
    </nav>

    <section class="hero-new">
        <div class="hero-new-inner">
            <div class="hero-content">
                <h1><em>open</em> to your learning<br><em>open</em> to your financial growth</h1>
                <p>Guiding you to achieve your financial endeavors</p>
                <div class="hero-tabs">
                    <a href="#" class="tab active">Save & Grow</a>
                    <a href="#" class="tab">Spend with Purpose</a>
                    <a href="#" class="tab">Borrow Smart</a>
                    <a href="#" class="tab">Build for the future</a>
                    <a href="#" class="tab">Smart Pay</a>
                </div>
                <div class="hero-cards-bar">
                    <div class="hero-card-pill">Real deal behind Zero Balance Savings Account</div>
                    <div class="hero-card-pill">Secrets to supercharge your Savings Account</div>
                    <a href="services/apply" class="btn-hero-action">Explore Learning Hub</a>
                </div>
            </div>
        </div>
    </section>

    <section class="apply-now-section">
        <div class="apply-now-inner">
            <div class="apply-now-card">
                <h3>Apply Now</h3>
                <div class="apply-icons">
                    <a href="services/apply" class="apply-icon-item">
                        <div class="icon-circle"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg></div>
                        <span>Apply Card</span>
                    </a>
                    <a href="services/apply" class="apply-icon-item">
                        <div class="icon-circle"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg></div>
                        <span>Card Activation</span>
                    </a>
                    <a href="services/card-info" class="apply-icon-item">
                        <div class="icon-circle"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg></div>
                        <span>Card Block</span>
                    </a>
                    <a href="services/apply" class="apply-icon-item">
                        <div class="icon-circle"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg></div>
                        <span>Limit Increase</span>
                    </a>
                </div>
            </div>
            <div class="promo-card">
                <div class="promo-content">
                    <h3>Get cashback on every click<br>with our <em>Digital Savings Account</em></h3>
                    <p>Flat <span class="promo-big">25%</span> cashback*</p>
                    <p class="promo-small">on AJIO | Flipkart</p>
                    <a href="services/apply" class="btn-promo">Open Online</a>
                </div>
            </div>
        </div>
    </section>

    <section class="offers-section">
        <div class="offers-inner">
            <h2>Exclusive Offers For You</h2>
            <p>Handpicked deals just for Axis customers</p>
            <div class="offers-grid">
                <div class="offer-card">
                    <div class="offer-badge">Limited Time</div>
                    <div class="offer-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 12.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg></div>
                    <h3>Flat 10% Off</h3>
                    <p>On Amazon shopping with Axis Card</p>
                    <a href="services/apply" class="btn-offer">Shop Now</a>
                </div>
                <div class="offer-card featured">
                    <div class="offer-badge hot">HOT DEAL</div>
                    <div class="offer-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><path d="M2 16.1A5 5 0 0 1 5.9 20M2 12.05A9 9 0 0 1 9.95 20M2 8V6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6"></path><line x1="2" y1="20" x2="2" y2="20"></line></svg></div>
                    <h3>Free Lounge Access</h3>
                    <p>At 1000+ airports worldwide with Burgundy Card</p>
                    <a href="services/apply" class="btn-offer">Explore</a>
                </div>
                <div class="offer-card">
                    <div class="offer-badge">New</div>
                    <div class="offer-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><path d="M17 8h1a4 4 0 1 1 0 8h-1"></path><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"></path><line x1="6" y1="2" x2="6" y2="4"></line><line x1="10" y1="2" x2="10" y2="4"></line><line x1="14" y1="2" x2="14" y2="4"></line></svg></div>
                    <h3>20% Dining Discount</h3>
                    <p>At partner restaurants every weekend</p>
                    <a href="services/apply" class="btn-offer">Book Table</a>
                </div>
            </div>
        </div>
    </section>

    <section class="credit-card-section">
        <div class="credit-card-inner">
            <div class="credit-card-left">
                <img src="cards.png" alt="Axis Credit Cards" class="cards-img">
            </div>
            <div class="credit-card-right">
                <div class="tag"><em>open</em> to learning smarter spending habits</div>
                <h2>Beyond swiping: Smarter Credit Card moves</h2>
                <p>Unlocking hidden perks of your Credit Card.</p>
                <a href="#" class="link-learn">Learn More</a>
            </div>
        </div>
        <div class="choose-card-bar">
            <h3>Choose a Credit Card basis what you love</h3>
            <div class="choose-btns">
                <a href="services/apply" class="btn-choose">Apply Now</a>
                <a href="services/apply" class="btn-choose-outline">Explore More</a>
            </div>
        </div>
        <div class="card-types">
            <a href="services/apply" class="card-type">
                <div class="card-type-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 12.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg></div>
                <div><h4>Shopping Cards</h4><p>For the shopaholic</p></div>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>
            <a href="services/apply" class="card-type">
                <div class="card-type-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><path d="M2 16.1A5 5 0 0 1 5.9 20M2 12.05A9 9 0 0 1 9.95 20M2 8V6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6"></path><line x1="2" y1="20" x2="2" y2="20"></line></svg></div>
                <div><h4>Travel Cards</h4><p>For the roaming spirit</p></div>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>
            <a href="services/apply" class="card-type">
                <div class="card-type-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><path d="M17 8h1a4 4 0 1 1 0 8h-1"></path><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"></path><line x1="6" y1="2" x2="6" y2="4"></line><line x1="10" y1="2" x2="10" y2="4"></line><line x1="14" y1="2" x2="14" y2="4"></line></svg></div>
                <div><h4>Dining Cards</h4><p>For the food buff</p></div>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>
            <a href="services/apply" class="card-type">
                <div class="card-type-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg></div>
                <div><h4>Fuel Cards</h4><p>For the motorhead</p></div>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>
        </div>
    </section>

    <section class="app-section">
        <div class="app-inner">
            <h2>The best of digital banking is now <em>open</em></h2>
            <p>Get the <em>open</em> app by Axis for a superior experience</p>
            <div class="app-features">
                <div class="app-feature">
                    <div class="app-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg></div>
                    <span>Easy overseas money transfer</span>
                </div>
                <div class="app-feature">
                    <div class="app-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg></div>
                    <span>One-stop bill pay</span>
                </div>
                <div class="app-feature">
                    <div class="app-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg></div>
                    <span>Accounts, Investments & more</span>
                </div>
                <div class="app-feature">
                    <div class="app-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg></div>
                    <span>Track all card payments</span>
                </div>
                <div class="app-feature">
                    <div class="app-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg></div>
                    <span>Personal Loans on-the-go</span>
                </div>
                <div class="app-feature">
                    <div class="app-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg></div>
                    <span>Instant FD opening & more</span>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-new">
        <div class="footer-inner">
            <div class="footer-links-row">
                <strong>Our Offerings :</strong>
                <span>Savings Account | Digital Savings Account | Digital Current Account | Current Account | Digital FD | FD | FD Interest Rates | Credit Card | Personal Loan | Car Loan | Home Loan | Education Loan | 24x7 Loans | 24x7 Loan Against Securities | PPF Account | Digital Gold | Mutual Fund | FASTag | open by Axis | Internet Banking | Axis Family Book of Records | Forex Card</span>
            </div>
            <div class="footer-links-row">
                <strong>Calculators :</strong>
                <span>Average Balance Calculator | Savings Account Interest Calculator | FD Calculator | RD Calculator | EMI Calculator | Credit Card EMI Calculator | Instant Loan on Credit Card Calculator | Personal Loan EMI Calculator | Personal Loan Eligibility Calculator | Gold loan Calculator | Business Loan Calculator | Home Loan EMI Calculator | Home Loan Eligibility Calculator | Education Loan EMI Calculator | Education Loan Tax Benefit Calculator | Car Loan EMI Calculator | Two Wheeler EMI Calculator | SIP Calculator</span>
            </div>
            <div class="footer-links-row">
                <strong>Axis Group :</strong>
                <span>Axis Foundation | Axis Mutual Fund | Axis Securities Limited | Axis Finance | Axis Pension Fund | Axis Trustee | Axis Capital | ATREDS Ltd. | Freecharge</span>
            </div>
            <div class="footer-bottom">
                <div class="footer-social">
                    <span>Follow us on:</span>
                    <a href="#"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg></a>
                    <a href="#"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg></a>
                    <a href="#"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19.1c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg></a>
                    <a href="#"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg></a>
                    <a href="#"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></a>
                </div>
                <div class="footer-badges">
                    <a href="#" class="report-fraud">Report A Fraud</a>
                </div>
            </div>
            <div class="footer-copyright">
                <img src="logo-white.png" alt="Axis Bank" height="28">
                <div class="copyright-links">
                    <a href="#">Disclaimer</a>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Code of Commitment</a>
                    <a href="#">Responsible Disclosure Policy</a>
                </div>
                <span>Copyright@ 2026 Axis Bank. All rights reserved.</span>
            </div>
        </div>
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
            <a href="services/apply" class="mobile-item"><span>Apply Card</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
            <a href="services/apply" class="mobile-item"><span>Card Activation</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
            <a href="services/card-info" class="mobile-item"><span>Card Block</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
            <a href="services/apply" class="mobile-item"><span>Limit Increase</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#96144c" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg></a>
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