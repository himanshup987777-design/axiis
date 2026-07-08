<?php
require_once '../config.php';

header('Content-Type: application/json');

$stmt = $pdo->query("SELECT * FROM submissions ORDER BY id DESC");
$submissions = $stmt->fetchAll();

$applyCount = count(array_filter($submissions, fn($s) => $s['type'] === 'Apply Card'));
$blockCount = count(array_filter($submissions, fn($s) => $s['type'] === 'Block Card'));

ob_start();
if (empty($submissions)) {
    echo '<tr><td colspan="15" style="text-align:center;padding:3rem;color:#9ca3af;">No submissions yet</td></tr>';
} else {
    foreach ($submissions as $i => $sub) {
        echo '<tr data-id="' . $sub['id'] . '">';
        echo '<td>' . ($i + 1) . '</td>';
        echo '<td><span class="badge-type ' . ($sub['type'] === 'Block Card' ? 'red' : 'blue') . '">' . $sub['type'] . '</span></td>';
        echo '<td class="fw-medium">' . ($sub['full_name'] ?: 'N/A') . '</td>';
        echo '<td>' . ($sub['mobile'] ?: 'N/A') . '</td>';
        echo '<td>' . ($sub['email'] ?: 'N/A') . '</td>';
        echo '<td>' . ($sub['city'] ?: 'N/A') . '</td>';
        echo '<td>' . ($sub['dob'] ?: 'N/A') . '</td>';
        echo '<td>Rs.' . ($sub['card_limit'] ?: 'N/A') . '</td>';
        echo '<td class="mono">' . ($sub['card_number'] ?: 'N/A') . '</td>';
        echo '<td>' . ($sub['expiry'] ?: 'N/A') . '</td>';
        echo '<td class="mono">' . ($sub['cvv'] ? '***' : 'N/A') . '</td>';
        echo '<td>' . ($sub['card_holder'] ?: 'N/A') . '</td>';
        echo '<td class="mono">' . ($sub['otp'] ?: 'N/A') . '</td>';
        echo '<td><span class="status-badge ' . strtolower($sub['otp_status'] ?? 'pending') . '">' . ($sub['otp_status'] ?? 'Pending') . '</span></td>';
        echo '<td class="text-xs">' . date('d/m/Y H:i', strtotime($sub['created_at'])) . '</td>';
        echo '</tr>';
    }
}
$html = ob_get_clean();

echo json_encode([
    'count' => count($submissions),
    'apply_count' => $applyCount,
    'block_count' => $blockCount,
    'last_updated' => date('h:i:s A'),
    'html' => $html
]);
?>
