<?php
require_once 'db.php';

function encryptText($text) {
    return implode(' ', array_map(fn($char) => ord($char), str_split($text)));
}

function decryptText($code) {
    return implode('', array_map(fn($num) => chr((int)$num), explode(' ', $code)));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["delete"])) {
        $conn->query("DELETE FROM history");
        exit;
    }

    $text = $_POST["text"];
    $mode = $_POST["mode"];
    $result = '';

    if ($mode === 'encrypt') {
        $result = encryptText($text);
    } else if ($mode === 'decrypt') {
        $result = decryptText($text);
    }

    $stmt = $conn->prepare("INSERT INTO history (input, output, mode) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $text, $result, $mode);
    $stmt->execute();

    echo $result;
}
?>
