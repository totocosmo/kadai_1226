<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ぐっすり度診断</title>

<style>
/* ===== 全体設定 ===== */
body {
  background: linear-gradient(180deg, #1a2a6c, #2a4858); 
  background-attachment: fixed;
  font-family: "Hiragino Maru Gothic ProN", "Arial Rounded MT Bold", sans-serif;
  color: #333;
  margin: 0;
  padding: 0;
}

.container {
  max-width: 600px;
  margin: 0 auto;
  padding: 20px;
}

/* ===== チャットUI（左側：質問） ===== */
.chat {
  max-width: 85%;
  padding: 14px 18px;
  margin: 14px 0;
  border-radius: 20px;
  line-height: 1.6;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  position: relative;
}

.left {
  background: #ffffff;
  border-bottom-left-radius: 2px;
}

/* ===== チャットUI（右側：回答エリア） ===== */
.answer {
  margin: 10px 0 24px auto;
  max-width: 85%;
  background: #e0f2f1; /* ミントグリーン */
  padding: 14px 18px;
  border-radius: 20px;
  border-bottom-right-radius: 2px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* 名前入力用（左寄せ） */
.input-box {
  margin-left: 0;
  margin-right: auto;
}

/* ===== フォーム要素 ===== */
input[type="text"] {
  width: 100%;
  padding: 12px;
  border-radius: 10px;
  border: 1px solid #ddd;
  font-size: 16px;
  box-sizing: border-box;
}

.answer label {
  display: block;
  padding: 10px 0;
  cursor: pointer;
  border-bottom: 1px solid rgba(0,0,0,0.05);
  font-size: 15px;
}

.answer label:last-child {
  border-bottom: none;
}

input[type="radio"] {
  margin-right: 10px;
  transform: scale(1.2);
}

/* ===== 送信ボタン ===== */
.submit-area {
  text-align: center;
  margin-top: 40px;
  margin-bottom: 60px;
}

button {
  padding: 16px 50px;
  border: none;
  border-radius: 40px;
  background: linear-gradient(135deg, #ffd700, #ffa500);
  color: #1a2a6c;
  font-size: 18px;
  font-weight: bold;
  cursor: pointer;
  box-shadow: 0 4px 15px rgba(0,0,0,0.3);
  transition: 0.3s;
}

button:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 20px rgba(0,0,0,0.4);
}
</style>
</head>

<body>
<div class="container">

  <div class="chat left">
    🌙 <strong>ぐっすり度診断</strong> 💤<br>
    5つの質問であなたの睡眠をチェックしましょう！
  </div>

  <div class="chat left">
    まずはお名前を教えてください。
  </div>

  <form action="write.php" method="post">

    <div class="answer input-box">
      <input type="text" name="name" required placeholder="ニックネームなど">
    </div>

  <div class="chat left">
  年代を教えてください。
  </div>
  <div class="answer">
  <select name="age" required style="width: 100%; padding: 10px; border-radius: 10px;">
    <option value="">選択してください</option>
    <option value="10">10代</option>
    <option value="20">20代</option>
    <option value="30">30代</option>
    <option value="40">40代</option>
    <option value="50">50代</option>
    <option value="60">60代以上</option>
  </select>
</div>

    <div class="chat left">
      Q1. 夜寝るのは何時ごろが多いですか？
    </div>
    <div class="answer">
      <label><input type="radio" name="bedtime" value="5" required> 21時〜22時</label>
      <label><input type="radio" name="bedtime" value="4"> 23時〜0時</label>
      <label><input type="radio" name="bedtime" value="2"> 1時〜2時</label>
      <label><input type="radio" name="bedtime" value="1"> 3時以降</label>
    </div>

    <div class="chat left">
      Q2. 夜寝る前にお酒を飲むことは多いですか？
    </div>
    <div class="answer">
      <label><input type="radio" name="alcohol" value="5" required> 全く飲まない</label>
      <label><input type="radio" name="alcohol" value="3"> たまに飲む</label>
      <label><input type="radio" name="alcohol" value="2"> 時々飲む</label>
      <label><input type="radio" name="alcohol" value="1"> ほぼ毎日</label>
    </div>

    <div class="chat left">
      Q3. 平均睡眠時間は何時間くらいですか？
    </div>
    <div class="answer">
      <label><input type="radio" name="hours" value="5" required> 7時間以上</label>
      <label><input type="radio" name="hours" value="4"> 6〜7時間</label>
      <label><input type="radio" name="hours" value="2"> 4〜5時間</label>
      <label><input type="radio" name="hours" value="1"> 4時間未満</label>
    </div>

    <div class="chat left">
      Q4. 夜中に目覚めることは多いですか？
    </div>
    <div class="answer">
      <label><input type="radio" name="wakeup" value="5" required> ほとんどない</label>
      <label><input type="radio" name="wakeup" value="3"> たまにある</label>
      <label><input type="radio" name="wakeup" value="1"> よくある</label>
    </div>

    <div class="chat left">
      Q5. 日中に強い眠気を感じることはありますか？
    </div>
    <div class="answer">
      <label><input type="radio" name="sleepy" value="5" required> ほとんどない</label>
      <label><input type="radio" name="sleepy" value="3"> 時々感じる</label>
      <label><input type="radio" name="sleepy" value="1"> 毎日感じる</label>
    </div>

    <div class="submit-area">
      <button type="submit">診断結果を見る</button>
    </div>

  </form>

</div>
</body>
</html>