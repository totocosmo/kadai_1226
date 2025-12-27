<?php
// ファイルのパス
$file_path = "data/data.txt";
$table_content = "";

// 集計用変数
$stats = [
    "10代" => ["sum" => 0, "count" => 0],
    "20代" => ["sum" => 0, "count" => 0],
    "30代" => ["sum" => 0, "count" => 0],
    "40代" => ["sum" => 0, "count" => 0],
    "50代" => ["sum" => 0, "count" => 0],
    "60代以上" => ["sum" => 0, "count" => 0],
];

if (file_exists($file_path)) {
    $file = fopen($file_path, "r");

    while ($line = fgets($file)) {
        $line = trim($line);
        if ($line === "") continue;

        $data = explode(",", $line);
        
        // データの割り当て
        $date    = htmlspecialchars($data[0]);
        $name    = htmlspecialchars($data[1]);
        $age     = htmlspecialchars($data[2]); // "20代" などの文字列
        $score   = (int)$data[3];
        $rank    = htmlspecialchars($data[4]);
        $bedtime = htmlspecialchars($data[5]);
        $alcohol = htmlspecialchars($data[6]);
        $hours   = htmlspecialchars($data[7]);
        $wakeup  = htmlspecialchars($data[8]);
        $sleepy  = htmlspecialchars($data[9]);

        // 【集計処理】年代がリストにあれば加算
        if (isset($stats[$age])) {
            $stats[$age]["sum"] += $score;
            $stats[$age]["count"] += 1;
        }

        // 行のHTML生成
        $score_style = ($score >= 22) ? "color: #00d4ff; font-weight: bold;" : (($score <= 12) ? "color: #ff5252; font-weight: bold;" : "");
        $table_content .= "<tr>
            <td class='nowrap'>{$date}</td>
            <td>{$name}<br><small>({$age})</small></td>
            <td style='{$score_style}'>{$score}<br><small>Rank: {$rank}</small></td>
            <td>{$bedtime}</td>
            <td>{$alcohol}</td>
            <td>{$hours}</td>
            <td>{$wakeup}</td>
            <td>{$sleepy}</td>
        </tr>";
    }
    fclose($file);
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>集計結果 - ぐっすり度診断</title>
    <style>
        body { background: #0f2027; color: #eee; font-family: sans-serif; margin: 0; padding: 20px; }
        .container { max-width: 1100px; margin: 0 auto; background: rgba(255, 255, 255, 0.05); padding: 25px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h2, h3 { text-align: center; color: #ffd700; }
        
        /* 集計カードのスタイル */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 15px; margin-bottom: 40px; }
        .stat-card { background: rgba(255, 255, 255, 0.1); padding: 15px; border-radius: 10px; text-align: center; border: 1px solid rgba(255,255,255,0.1); }
        .stat-age { font-size: 0.9rem; color: #00d4ff; margin-bottom: 5px; }
        .stat-avg { font-size: 1.5rem; font-weight: bold; }
        .stat-count { font-size: 0.7rem; opacity: 0.6; }

        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; min-width: 800px; }
        th, td { padding: 12px 10px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); text-align: left; }
        th { background: rgba(255, 255, 255, 0.1); color: #ffd700; }
        .footer { margin-top: 30px; text-align: center; }
        .btn { display: inline-block; padding: 10px 25px; background: #ffd700; color: #0f2027; text-decoration: none; border-radius: 50px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>🌙 ぐっすり度診断 分析レポート</h2>

    <h3>【年代別 平均スコア】</h3>
    <div class="stats-grid">
        <?php foreach ($stats as $age_label => $data): ?>
            <?php 
                $avg = ($data["count"] > 0) ? round($data["sum"] / $data["count"], 1) : "-";
            ?>
            <div class="stat-card">
                <div class="stat-age"><?= $age_label ?></div>
                <div class="stat-avg"><?= $avg ?><span style="font-size: 0.8rem; font-weight: normal;"> 点</span></div>
                <div class="stat-count">回答数: <?= $data["count"] ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <h3>【詳細回答ログ】</h3>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>日時</th>
                    <th>お名前</th>
                    <th>結果</th>
                    <th>Q1.就寝</th>
                    <th>Q2.お酒</th>
                    <th>Q3.時間</th>
                    <th>Q4.目覚め</th>
                    <th>Q5.眠気</th>
                </tr>
            </thead>
            <tbody>
                <?= $table_content ?>
            </tbody>
        </table>
    </div>

    <div class="footer">
        <a href="post.php" class="btn">診断ページへ戻る</a>
    </div>
</div>

</body>
</html>