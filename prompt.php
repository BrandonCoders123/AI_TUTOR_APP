<?php
// prompt.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prompt = $_POST['prompt'] ?? '';

    if (!empty($prompt)) {
        // In a real app, you might save or process the prompt here.
        // For now, just return "yes" if a prompt was received.
        echo "yes";
    } else {
        echo "no";
    }
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Prompt Checker</title>
</head>
<body>
    <h1>Prompt Checker</h1>
    <form method="POST">
        <label for="prompt">Enter your prompt:</label><br>
        <textarea id="prompt" name="prompt" rows="4" cols="50" required></textarea><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
