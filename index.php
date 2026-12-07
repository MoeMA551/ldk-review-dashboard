
<?php
// Read review data
$file = 'reviews.json';

$data = [];

if (file_exists($file)) {
    $data = json_decode(file_get_contents($file), true) ?? [];
}

$agoda = $data['agoda'] ?? null;
$booking = $data['booking'] ?? null;
$expedia = $data['expedia'] ?? null;
$hostelworld = $data['hostelworld'] ?? null;
$rakuten = $data['rakuten'] ?? null;
$jalan = $data['jalan'] ?? null;
$google = $data['google'] ?? null;

$updated = $data['updated_at'] ?? '---';

$total = ($agoda ?? 0) + ($booking ?? 0) + ($expedia ?? 0);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="60">

    <title>LDK Review Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <h1>口コミ自動回収</h1>

    <h2>Grand Hostel LDK 東京西葛西</h2>

    <p id="update-time">
        最終更新：<?= htmlspecialchars($updated) ?>
    </p>

    <p class="date">
        <?= date('Y年m月d日') ?>までの口コミ数
    </p>

    <div class="review-card">
        <h3>Agoda</h3>
        <p><?= $agoda !== null ? number_format($agoda) . '件' : '---' ?></p>
    </div>

    <div class="review-card">
        <h3>Booking.com</h3>
        <p><?= $booking !== null ? number_format($booking) . '件' : '---' ?></p>
    </div>

    <div class="review-card">
        <h3>Expedia</h3>
        <p><?= $expedia !== null ? number_format($expedia) . '件' : '---' ?></p>
    </div>
    <div class="review-card">
        <h3>HostelWorld</h3>
        <p><?= $hostelworld !== null ? number_format($hostelworld) . '件' : '---' ?></p>
    </div>
    <div class="review-card">
        <h3>Rakuten</h3>
        <p><?= $rakuten !== null ? number_format($expedia) . '件' : '---' ?></p>
    </div>
    <div class="review-card">
        <h3>Jalan</h3>
        <p><?= $jalan !== null ? number_format($expedia) . '件' : '---' ?></p>
    </div>
    <div class="review-card">
        <h3>Google</h3>
        <p><?= $google !== null ? number_format($expedia) . '件' : '---' ?></p>
    </div>
    <div class="total-card">
        <h3>合計口コミ数</h3>
        <p><?= number_format($total) ?>件</p>
    </div>
</div>
</body>
</html>
