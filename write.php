<?php
// 1. POSTデータ取得
$name    = htmlspecialchars($_POST['name']);
$age     = (int)$_POST['age']; // 年代
$bedtime = (int)$_POST['bedtime'];
$alcohol = (int)$_POST['alcohol'];
$hours   = (int)$_POST['hours'];
$wakeup  = (int)$_POST['wakeup'];
$sleepy  = (int)$_POST['sleepy'];

// 2. 合計点の計算（最大25点）
$total_score = $bedtime + $alcohol + $hours + $wakeup + $sleepy;

// 3. 保存用に、数値からテキストへ変換
// ※post.phpのvalue設定に対応させています
$bedtime_txt = ($bedtime == 5) ? "21-22時" : (($bedtime == 4) ? "23-0時" : (($bedtime == 2) ? "1-2時" : "3時以降"));
$alcohol_txt = ($alcohol == 5) ? "飲まない" : (($alcohol == 3) ? "たまに" : (($alcohol == 2) ? "時々" : "ほぼ毎日"));
$hours_txt   = ($hours == 5) ? "7h以上" : (($hours == 4) ? "6-7h" : (($hours == 2) ? "4-5h" : "4h未満"));
$wakeup_txt  = ($wakeup == 5) ? "ほとんどなし" : (($wakeup == 3) ? "たまにある" : "よくある");
$sleepy_txt  = ($sleepy == 5) ? "ほとんどなし" : (($sleepy == 3) ? "時々感じる" : "毎日感じる");

// 4. 年代別の適正睡眠時間メッセージ
$age_advice = "";
if ($age <= 20) {
    $age_advice = "10〜20代は脳のメンテナンスのため、8時間程度の睡眠が理想的です。夜更かしに注意しましょう。";
} elseif ($age <= 40) {
    $age_advice = "働き盛りの30〜40代はストレスが溜まりやすい時期。寝る1時間前のスマホを控えるだけで質が上がります。";
} else {
    $age_advice = "50代以降は眠りが浅くなるのが自然な変化です。朝の日光を浴びてリズムを作るのがコツです。";
}

// 5. 判定ランクとコメント
if ($total_score >= 22) {
    $rank = "SSS";
    $status = "快眠エグゼクティブ";
    $comment = "文句なしの素晴らしい睡眠習慣です！";
} elseif ($total_score >= 18) {
    $rank = "A";
    $status = "ぐっすり良好";
    $comment = "概ね良い眠りです。少しの意識でさらに向上します。";
} elseif ($total_score >= 12) {
    $rank = "B";
    $status = "睡眠不足予備軍";
    $comment = "疲れが取り切れていないようです。休息を優先してください。";
} else {
    $rank = "C";
    $status = "お疲れ限界モード";
    $comment = "睡眠の質・量ともに危険信号です。生活リズムの見直しを！";
}

// 6. データ保存（data/data.txt）
// 保存形式: 日時, 名前, 年代, スコア, ランク, 就寝, お酒, 時間, 目覚め, 眠気
$date = date("Y-m-d H:i:s");
$save_data = "{$date},{$name},{$age}代,{$total_score},{$rank},{$bedtime_txt},{$alcohol_txt},{$hours_txt},{$wakeup_txt},{$sleepy_txt}\n";

$file = fopen("data/data.txt", "a");
if ($file) {
    fwrite($file, $save_data);
    fclose($file);
}

// 7. 診断結果画面の表示
?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>診断結果 - ぐっすり度診断</title>
<style>
    body {
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        color: #fff;
        font-family: "Helvetica Neue", Arial, "Hiragino Kaku Gothic ProN", "Hiragino Sans", sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
        box-sizing: border-box;
    }
    .result-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(15px);
        padding: 40px;
        border-radius: 30px;
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.2);
        max-width: 500px;
        width: 100%;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    .user-name { font-size: 1.2rem; opacity: 0.9; }
    .rank-title { font-size: 2rem; color: #ffd700; margin: 10px 0; font-weight: bold; }
    .score-circle {
        width: 140px;
        height: 140px;
        border: 5px solid #ffd700;
        border-radius: 50%;
        margin: 20px auto;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background: rgba(0,0,0,0.2);
    }
    .score-num { font-size: 2.8rem; font-weight: bold; line-height: 1; }
    .score-total { font-size: 0.9rem; opacity: 0.7; }
    .rank-letter { font-size: 1.3rem; margin-top: 5px; color: #00f2fe; }
    
    .comment-box {
        background: rgba(0,0,0,0.3);
        padding: 20px;
        border-radius: 15px;
        margin: 20px 0;
        text-align: left;
        line-height: 1.6;
        font-size: 0.95rem;
    }
    .advice-tag {
        display: inline-block;
        background: #ffd700;
        color: #000;
        padding: 2px 10px;
        border-radius: 5px;
        font-size: 0.8rem;
        font-weight: bold;
        margin-bottom: 8px;
    }
    .btn {
        display: inline-block;
        margin-top: 20px;
        padding: 15px 40px;
        background: #fff;
        color: #0f2027;
        text-decoration: none;
        border-radius: 50px;
        font-weight: bold;
        transition: 0.3s;
    }
    .btn:hover { background: #ffd700; transform: scale(1.05); }
</style>
</head>
<body>

<div class="result-card">
    <div class="user-name"><?= $name ?> さんの診断結果</div>
    <div class="rank-title"><?= $status ?></div>

    <div class="score-circle">
        <div class="score-total">Score</div>
        <div class="score-num"><?= $total_score ?></div>
        <div class="rank-letter">Rank <?= $rank ?></div>
    </div>

    <div class="comment-box">
        <strong>【診断コメント】</strong><br>
        <?= $comment ?><br><br>
        <span class="advice-tag"><?= $age ?>代へのアドバイス</span><br>
        <?= $age_advice ?>
    </div>

    <a href="post.php" class="btn">もう一度診断する</a>
</div>

</body>
</html>