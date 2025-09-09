<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator PHP Sederhana</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            width: 350px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input[type="number"],
        select,
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-top: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .hasil {
            margin-top: 20px;
            background-color: #f0f0f0;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator PHP</h2>
        <form method="post">
            <label>Angka Pertama:</label>
            <input type="number" name="angka1" step="any" value="<?php echo isset($_POST['angka1']) ? $_POST['angka1'] : '' ?>" required>

            <label>Operator:</label>
            <select name="operator" required>
                <option value="+" <?php if(isset($_POST['operator']) && $_POST['operator'] == '+') echo 'selected'; ?>>+</option>
                <option value="-" <?php if(isset($_POST['operator']) && $_POST['operator'] == '-') echo 'selected'; ?>>-</option>
                <option value="*" <?php if(isset($_POST['operator']) && $_POST['operator'] == '*') echo 'selected'; ?>>×</option>
                <option value="/" <?php if(isset($_POST['operator']) && $_POST['operator'] == '/') echo 'selected'; ?>>÷</option>
            </select>

            <label>Angka Kedua:</label>
            <input type="number" name="angka2" step="any" value="<?php echo isset($_POST['angka2']) ? $_POST['angka2'] : '' ?>" required>

            <input type="submit" name="hitung" value="Hitung">
        </form>

        <?php
        if (isset($_POST['hitung'])) {
            $angka1 = $_POST['angka1'];
            $angka2 = $_POST['angka2'];
            $operator = $_POST['operator'];
            $hasil = "";

            if ($operator == '/' && $angka2 == 0) {
                echo "<div class='hasil error'>Error: Tidak bisa membagi dengan nol!</div>";
            } else {
                switch ($operator) {
                    case '+':
                        $hasil = $angka1 + $angka2;
                        break;
                    case '-':
                        $hasil = $angka1 - $angka2;
                        break;
                    case '*':
                        $hasil = $angka1 * $angka2;
                        break;
                    case '/':
                        $hasil = $angka1 / $angka2;
                        break;
                }

                echo "<div class='hasil'>Hasil: {$angka1} {$operator} {$angka2} = <strong>{$hasil}</strong></div>";
            }
        }
        ?>
    </div>
</body>
</html>
