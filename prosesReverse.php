<?php

function encryptReverse($text)
{
    return strrev($text);
}

function decryptReverse($cipher)
{
    return strrev($cipher);
}

$plainText = $_POST['text'];

$encryptedText = encryptReverse($plainText);

$decryptedText = decryptReverse($encryptedText);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Reverse Text</title>
    <link rel="stylesheet" href="styleReverse.css">
</head>
<body>

<div class="container">

    <h1>Hasil Kriptografi</h1>

    <div class="box">
        <h3>Teks Asli</h3>
        <p><?php echo htmlspecialchars($plainText); ?></p>
    </div>

    <div class="box">
        <h3>Hasil Enkripsi</h3>
        <p><?php echo htmlspecialchars($encryptedText); ?></p>
    </div>

    <div class="box">
        <h3>Hasil Dekripsi</h3>
        <p><?php echo htmlspecialchars($decryptedText); ?></p>
    </div>

    <a href="reverseText.php" class="btn">
        Kembali
    </a>

</div>

</body>
</html>