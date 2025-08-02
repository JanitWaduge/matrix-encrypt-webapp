<?php
// Encryption and Decryption Functions
function encryptText($text) {
    $chars = str_split($text);
    $encrypted = [];
    foreach ($chars as $char) {
        $ascii = ord($char);
        $encrypted[] = str_pad($ascii, 3, '0', STR_PAD_LEFT);
    }
    return implode('-', $encrypted);
}

function decryptCode($code) {
    $parts = explode('-', $code);
    $decrypted = '';
    foreach ($parts as $part) {
        if (is_numeric($part)) {
            $decrypted .= chr((int)$part);
        }
    }
    return $decrypted;
}

$response = null;
$history = [
    'textToCode' => [],
    'codeToText' => []
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['mode'];
    $input = $_POST['input'];

    if ($mode === 'encrypt') {
        $result = encryptText($input);
        $history['textToCode'][] = ['input' => $input, 'output' => $result];
        $response = ['result' => $result, 'history' => $history];
    } else if ($mode === 'decrypt') {
        $result = decryptCode($input);
        $history['codeToText'][] = ['input' => $input, 'output' => $result];
        $response = ['result' => $result, 'history' => $history];
    }

    echo json_encode($response);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Encrypt Secret</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<canvas id="matrixCanvas"></canvas>

<div class="container">
    <h1>EncryptSecret</h1>

    <textarea id="inputText" placeholder="Enter text or code here..."></textarea>

    <div class="buttons">
        <button onclick="convert('encrypt')">Text ➜ Code</button>
        <button onclick="convert('decrypt')">Code ➜ Text</button>
        <button onclick="clearFields()">Clear</button>
        <button onclick="copyOutput()">Copy Output</button>
    </div>

    <textarea id="outputText" placeholder="Converted result..." readonly></textarea>

    <div class="history-buttons">
        <button onclick="toggleHistory('textToCode')">Show Text ➜ Code History</button>
        <button onclick="toggleHistory('codeToText')">Show Code ➜ Text History</button>
        <button onclick="clearHistory()">Clear History</button>
    </div>

    <div class="history" id="historyDisplay"></div>
</div>

<script src="script.js"></script>
</body>
</html>
