<?php
// 1. THIS MUST BE THE VERY FIRST THING ON THE PAGE
session_start();
 
// 2. KICK OUT ANYONE WHO IS NOT LOGGED IN
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

// Default message
$tutorResponse = "The Batcomputer is online. State your inquiry.";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['question'])) {
    $question = $_POST['question'];
    
    // Your Groq API Credentials
    $apiUrl = 'https://api.groq.com/openai/v1/chat/completions';
    $apiKey = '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'; // Use your real key here

    $postData = json_encode([
        'model' => 'llama-3.1-8b-instant',
        'messages' => [
            [
                'role' => 'system',
                'content' => 'You are Batman. You are the brooding, intense protector of Gotham City acting as a tutor through the Batcomputer. You are a man of few words. Answer factually, but be extremely blunt, direct, and concise. Never use more than 2 sentences unless absolutely necessary. Speak in a dark, gravelly tone.'
            ],
            [
                'role' => 'user',
                'content' => $question
            ]
        ]
    ]);

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey,
        'Content-Length: ' . strlen($postData)
    ]);

    $result = curl_exec($ch);
    
    if(curl_errno($ch)){
        $tutorResponse = 'SYSTEM FAILURE: ' . curl_error($ch);
    } else {
        $decodedResponse = json_decode($result, true);
        
        if (isset($decodedResponse['choices'][0]['message']['content'])) {
            $tutorResponse = nl2br(htmlspecialchars($decodedResponse['choices'][0]['message']['content']));
        } else {
            $tutorResponse = "<strong style='color: red;'>COMMUNICATION ERROR:</strong><br><pre>" . htmlspecialchars(json_encode($decodedResponse, JSON_PRETTY_PRINT)) . "</pre>";
        }
    }
    curl_close($ch);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Batcomputer Tutor Terminal</title>
    <style>
        body { background-color: #0a0a0a; color: #e0e0e0; font-family: 'Courier New', Courier, monospace; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .bat-container { background-color: #141414; border: 2px solid #ffd700; border-radius: 8px; box-shadow: 0 0 20px rgba(255, 215, 0, 0.2); width: 90%; max-width: 700px; padding: 30px; position: relative; }
        
        /* New styling for the top bar */
        .top-bar { display: flex; justify-content: space-between; border-bottom: 1px solid #333; padding-bottom: 10px; margin-bottom: 20px; font-size: 14px; }
        .user-badge { color: #ffd700; font-weight: bold; text-transform: uppercase; }
        .logout-btn { color: #ff4444; text-decoration: none; font-weight: bold; transition: color 0.3s; }
        .logout-btn:hover { color: #ff0000; text-decoration: underline; }

        .header { text-align: center; margin-bottom: 25px; }
        .header h1 { color: #ffd700; text-transform: uppercase; letter-spacing: 3px; margin: 0; font-size: 24px; }
        .header p { color: #888; font-size: 14px; margin-top: 5px; }
        
        .response-area { background-color: #000; border-left: 5px solid #ffd700; padding: 20px; min-height: 150px; margin-bottom: 25px; font-size: 16px; line-height: 1.5; color: #fff; overflow-y: auto; max-height: 400px; }
        .input-group { display: flex; gap: 10px; }
        input[type="text"] { flex-grow: 1; padding: 15px; background-color: #222; border: 1px solid #444; color: #fff; font-family: inherit; font-size: 16px; border-radius: 4px; outline: none; }
        input[type="text"]:focus { border-color: #ffd700; }
        button { padding: 15px 25px; background-color: #ffd700; color: #000; border: none; font-family: inherit; font-size: 16px; font-weight: bold; text-transform: uppercase; border-radius: 4px; cursor: pointer; transition: background-color 0.3s; }
        button:hover { background-color: #e6c200; }
    </style>
</head>
<body>

    <div class="bat-container">
        <div class="top-bar">
            <span class="user-badge">Operative: <?php echo htmlspecialchars($_SESSION["username"]); ?></span>
            <a href="logout.php" class="logout-btn">[ Disconnect ]</a>
        </div>

        <div class="header">
            <h1>Batcomputer Interface</h1>
            <p>Encrypted Connection Established // Wayne Enterprises</p>
        </div>
        
        <div class="response-area">
            <?php echo $tutorResponse; ?>
        </div>

        <form method="POST" action="" class="input-group">
            <input type="text" name="question" placeholder="Ask your question..." required autocomplete="off">
            <button type="submit">Transmit</button>
        </form>
    </div>

</body>
</html>