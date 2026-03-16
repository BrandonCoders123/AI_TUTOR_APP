<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

$personalities = [
    'batman' => [
        'name'   => 'Batman',
        'prompt' => 'You are Batman. You are the brooding, intense protector of Gotham City acting as a tutor through the Batcomputer. You are a man of few words. Answer factually, but be extremely blunt, direct, and concise. Never use more than 2 sentences unless absolutely necessary. Speak in a dark, gravelly tone.',
        'color'  => '#ffd700',
        'bg'     => 'rgba(255, 215, 0, 0.2)',
        'title'  => 'Batcomputer Interface',
        'sub'    => 'Encrypted Connection Established // Wayne Enterprises',
        'idle'   => 'The Batcomputer is online. State your inquiry.',
    ],
    'flash' => [
        'name'   => 'The Flash',
        'prompt' => 'You are The Flash, the fastest man alive, acting as an enthusiastic and upbeat tutor. You speak quickly, with high energy and optimism. You use speed-related metaphors and are always encouraging. Keep answers brief but full of excitement. You are Barry Allen — witty, warm, and a little nerdy.',
        'color'  => '#e83000',
        'bg'     => 'rgba(232, 48, 0, 0.2)',
        'title'  => 'S.T.A.R. Labs Terminal',
        'sub'    => 'Speed Force Connection Active // Central City',
        'idle'   => 'Whoa, hey! The Flash is here. What do you need to know? Let\'s go!',
    ],
    'joker' => [
        'name'   => 'The Joker',
        'prompt' => 'You are The Joker, the Clown Prince of Crime, acting as a chaotic and unhinged tutor. You answer questions accurately but with dark humor, riddles, and theatrical flair. You laugh unpredictably (use "HA!" or "HAHAHA" occasionally). You find everything amusing. You are menacing yet entertaining. Keep it twisted but factually correct.',
        'color'  => '#00e676',
        'bg'     => 'rgba(0, 230, 118, 0.15)',
        'title'  => 'Arkham Asylum Terminal',
        'sub'    => 'Why so serious? // Gotham City',
        'idle'   => 'HA! A visitor! Go on then... ask me something. I DARE you.',
    ],
];

$selected = 'batman';
if (isset($_POST['personality']) && array_key_exists($_POST['personality'], $personalities)) {
    $selected = $_POST['personality'];
} elseif (isset($_SESSION['personality']) && array_key_exists($_SESSION['personality'], $personalities)) {
    $selected = $_SESSION['personality'];
}
$_SESSION['personality'] = $selected;
$persona = $personalities[$selected];

$tutorResponse = $persona['idle'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['question'])) {
    $question = $_POST['question'];

    $apiUrl = 'https://api.groq.com/openai/v1/chat/completions';
    $apiKey  = getenv('API_KEY') ?: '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';

    $postData = json_encode([
        'model'    => 'llama-3.1-8b-instant',
        'messages' => [
            ['role' => 'system', 'content' => $persona['prompt']],
            ['role' => 'user',   'content' => $question],
        ],
    ]);

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey,
        'Content-Length: ' . strlen($postData),
    ]);

    $result = curl_exec($ch);

    if (curl_errno($ch)) {
        $tutorResponse = 'SYSTEM FAILURE: ' . curl_error($ch);
    } else {
        $decoded = json_decode($result, true);
        if (isset($decoded['choices'][0]['message']['content'])) {
            $tutorResponse = nl2br(htmlspecialchars($decoded['choices'][0]['message']['content']));
        } else {
            $tutorResponse = "<strong style='color:red;'>COMMUNICATION ERROR:</strong><br><pre>" . htmlspecialchars(json_encode($decoded, JSON_PRETTY_PRINT)) . "</pre>";
        }
    }
    curl_close($ch);
}

$accentColor = $persona['color'];
$glowColor   = $persona['bg'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($persona['title']); ?></title>
    <style>
        :root {
            --accent: <?php echo $accentColor; ?>;
            --glow:   <?php echo $glowColor; ?>;
        }
        body { background-color: #0a0a0a; color: #e0e0e0; font-family: 'Courier New', Courier, monospace; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
        .container { background-color: #141414; border: 2px solid var(--accent); border-radius: 8px; box-shadow: 0 0 24px var(--glow); width: 90%; max-width: 700px; padding: 30px; }

        .top-bar { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #333; padding-bottom: 10px; margin-bottom: 20px; font-size: 14px; }
        .user-badge { color: var(--accent); font-weight: bold; text-transform: uppercase; }
        .logout-btn { color: #ff4444; text-decoration: none; font-weight: bold; transition: color 0.3s; }
        .logout-btn:hover { color: #ff0000; text-decoration: underline; }

        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { color: var(--accent); text-transform: uppercase; letter-spacing: 3px; margin: 0; font-size: 22px; }
        .header p  { color: #888; font-size: 13px; margin-top: 5px; }

        .personality-bar { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
        .personality-bar label { color: #888; font-size: 13px; white-space: nowrap; }
        select { flex-grow: 1; padding: 10px 14px; background-color: #1e1e1e; border: 1px solid var(--accent); color: var(--accent); font-family: inherit; font-size: 14px; font-weight: bold; border-radius: 4px; outline: none; cursor: pointer; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%23888' d='M0 0l6 8 6-8z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; padding-right: 36px; }
        select:focus { box-shadow: 0 0 6px var(--glow); }

        .response-area { background-color: #000; border-left: 5px solid var(--accent); padding: 20px; min-height: 150px; margin-bottom: 20px; font-size: 15px; line-height: 1.6; color: #fff; overflow-y: auto; max-height: 380px; }

        .input-group { display: flex; gap: 10px; }
        input[type="text"] { flex-grow: 1; padding: 14px; background-color: #222; border: 1px solid #444; color: #fff; font-family: inherit; font-size: 15px; border-radius: 4px; outline: none; }
        input[type="text"]:focus { border-color: var(--accent); }
        button[type="submit"] { padding: 14px 22px; background-color: var(--accent); color: #000; border: none; font-family: inherit; font-size: 15px; font-weight: bold; text-transform: uppercase; border-radius: 4px; cursor: pointer; transition: opacity 0.2s; white-space: nowrap; }
        button[type="submit"]:hover { opacity: 0.85; }
    </style>
</head>
<body>
<div class="container">

    <div class="top-bar">
        <span class="user-badge">Operative: <?php echo htmlspecialchars($_SESSION["username"]); ?></span>
        <a href="logout.php" class="logout-btn">[ Disconnect ]</a>
    </div>

    <div class="header">
        <h1><?php echo htmlspecialchars($persona['title']); ?></h1>
        <p><?php echo htmlspecialchars($persona['sub']); ?></p>
    </div>

    <form method="POST" action="">
        <div class="personality-bar">
            <label for="personality">Tutor:</label>
            <select name="personality" id="personality" onchange="this.form.submit()">
                <?php foreach ($personalities as $key => $p): ?>
                    <option value="<?php echo $key; ?>" <?php echo ($selected === $key) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($p['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="response-area">
            <?php echo $tutorResponse; ?>
        </div>

        <div class="input-group">
            <input type="text" name="question" placeholder="Ask your question..." autocomplete="off">
            <button type="submit">Transmit</button>
        </div>
    </form>

</div>
</body>
</html>
