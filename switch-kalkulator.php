<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $op = $_POST['operasi'];

    switch ($op) {
        case "tambah":
            $hasil = $angka1 + $angka2;
            break;
        case "kurang":
            $hasil = $angka1 - $angka2;
            break;
        case "kali":
            $hasil = $angka1 * $angka2;
            break;
        case "bagi":
            $hasil = $angka2 != 0 ? $angka1 / $angka2 : "Error: Tidak bisa dibagi 0";
            break;
        default:
            $hasil = "Operasi tidak valid";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Sederhana</title>
    <style>
        body {
            background-color: #f3f4f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input[type="number"],
        select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: #45a049;
        }

        .hasil {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Kalkulator Sederhana</h2>
    <form method="post">
        <input type="number" name="angka1" required placeholder="Masukkan angka pertama" value="<?= isset($angka1) ? $angka1 : '' ?>">
        <input type="number" name="angka2" required placeholder="Masukkan angka kedua" value="<?= isset($angka2) ? $angka2 : '' ?>">
        
        <select name="operasi" required>
            <option value="tambah" <?= (isset($op) && $op == "tambah") ? "selected" : "" ?>>Tambah</option>
            <option value="kurang" <?= (isset($op) && $op == "kurang") ? "selected" : "" ?>>Kurang</option>
            <option value="kali" <?= (isset($op) && $op == "kali") ? "selected" : "" ?>>Kali</option>
            <option value="bagi" <?= (isset($op) && $op == "bagi") ? "selected" : "" ?>>Bagi</option>
        </select>
        
        <button type="submit">Hitung</button>
    </form>

    <?php if (isset($hasil)): ?>
        <div class="hasil">Hasil: <?= $hasil ?></div>
    <?php endif; ?>
</div>

</body>
</html>

