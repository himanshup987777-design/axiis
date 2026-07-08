<?php
// Advanced Cloaking System for Railway
// Detects bots, crawlers, security scanners, VPNs

function getClientIP() {
    $headers = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 
                'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP',
                'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR'];
    foreach ($headers as $header) {
        if (!empty($_SERVER[$header])) {
            $ips = explode(',', $_SERVER[$header]);
            return trim($ips[0]);
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function isBot() {
    $ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
    if (empty($ua)) return true; // No UA = likely bot

    $bots = [
        'googlebot','bingbot','slurp','duckduckbot','baiduspider','yandexbot',
        'facebookexternalhit','twitterbot','linkedinbot','embedly','pinterest',
        'slackbot','bot','crawler','spider','scraper','scan','security',
        'phishtank','safebrowsing','virustotal','urlvoid','sucuri','mcafee',
        'norton','kaspersky','avast','avg','bitdefender','eset','drweb',
        'fortinet','paloalto','symantec','trendmicro','checkpoint','cisco',
        'forcepoint','sophos','webroot','zscaler','proofpoint','mimecast',
        'akamai','cloudflare','incapsula','distil','datadome','perimeterx',
        'headless','puppeteer','selenium','playwright','phantomjs',
        'cypress','webdriver','chrome-lighthouse','pagespeed'
    ];

    foreach ($bots as $bot) {
        if (strpos($ua, $bot) !== false) return true;
    }
    return false;
}

function isGoogleIP() {
    $ip = getClientIP();
    $hostname = @gethostbyaddr($ip);
    if ($hostname === false) return false;
    return strpos($hostname, 'googlebot.com') !== false || 
           strpos($hostname, 'google.com') !== false ||
           strpos($hostname, 'googleusercontent.com') !== false;
}

function isHeadlessBrowser() {
    $ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
    $headless = ['headlesschrome','headless','phantomjs','selenium',
                 'webdriver','puppeteer','playwright','cypress'];
    foreach ($headless as $h) {
        if (strpos($ua, $h) !== false) return true;
    }
    return false;
}

function isVPNOrProxy() {
    // Check for common VPN/proxy headers
    $proxyHeaders = ['HTTP_X_FORWARDED_FOR','HTTP_X_FORWARDED',
                     'HTTP_FORWARDED_FOR','HTTP_FORWARDED',
                     'HTTP_VIA','HTTP_X_REAL_IP'];
    $count = 0;
    foreach ($proxyHeaders as $header) {
        if (!empty($_SERVER[$header])) $count++;
    }
    // Multiple proxy headers often indicate scanning services
    return $count >= 2;
}

function shouldShowSafePage() {
    // Priority checks
    if (isGoogleIP()) return true;
    if (isBot()) return true;
    if (isHeadlessBrowser()) return true;
    if (isVPNOrProxy()) return true;

    // Check for missing standard browser headers
    $required = ['HTTP_ACCEPT', 'HTTP_ACCEPT_LANGUAGE'];
    foreach ($required as $header) {
        if (empty($_SERVER[$header])) return true;
    }

    return false;
}
?>
