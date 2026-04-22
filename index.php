<?php
session_start();

// Ініціалізація нової гри
if (!isset($_SESSION['board']) || isset($_GET['reset'])) {
    $_SESSION['board'] = array_fill(0, 9, '');
    $_SESSION['current'] = 'X';
    $_SESSION['winner'] = null;
    $_SESSION['gameOver'] = false;
}

// Обробка ходу
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cell'])) {
    $cell = (int)$_POST['cell'];
    if (
        $cell >= 0 && $cell <= 8 &&
        $_SESSION['board'][$cell] === '' &&
        !$_SESSION['gameOver']
    ) {
        $_SESSION['board'][$cell] = $_SESSION['current'];
        $_SESSION['winner'] = checkWinner($_SESSION['board']);

        if ($_SESSION['winner']) {
            $_SESSION['gameOver'] = true;
        } elseif (!in_array('', $_SESSION['board'])) {
            $_SESSION['gameOver'] = true; // нічия
        } else {
            $_SESSION['current'] = ($_SESSION['current'] === 'X') ? 'O' : 'X';
        }
    }
    // Редірект щоб уникнути повторного POST при оновленні сторінки
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

function checkWinner($board) {
    $lines = [
        [0,1,2],[3,4,5],[6,7,8],
        [0,3,6],[1,4,7],[2,5,8],
        [0,4,8],[2,4,6]
    ];
    foreach ($lines as [$a,$b,$c]) {
        if ($board[$a] !== '' && $board[$a] === $board[$b] && $board[$b] === $board[$c]) {
            return $board[$a];
        }
    }
    return null;
}

$board    = $_SESSION['board'];
$current  = $_SESSION['current'];
$winner   = $_SESSION['winner'];
$gameOver = $_SESSION['gameOver'];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Хрестики-нолики</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px;
            background: #f0f4f0;
        }
        h1 { color: #2d3e33; }
        .status {
            font-size: 20px;
            margin: 15px 0;
            font-weight: bold;
            color: #c0392b;
        }
        .board {
            display: grid;
            grid-template-columns: repeat(3, 100px);
            gap: 8px;
            margin-bottom: 20px;
        }
        .cell {
            width: 100px;
            height: 100px;
            background: white;
            border: 3px solid #2d6a4f;
            border-radius: 10px;
            font-size: 48px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }
        .cell:hover:not([disabled]) { background: #e8f5e9; }
        .cell[disabled] { cursor: default; }
        .cell.x { color: #e74c3c; }
        .cell.o { color: #2980b9; }
        .reset-btn {
            padding: 12px 35px;
            font-size: 16px;
            background: #2d6a4f;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .reset-btn:hover { background: #1b4332; }
    </style>
</head>
<body>

<h1>Хрестики-нолики</h1>

<div class="status">
    <?php
    if ($winner) {
        echo "Переміг гравець: <strong>$winner</strong>! 🎉";
    } elseif ($gameOver) {
        echo "Нічия! 🤝";
    } else {
        echo "Хід гравця: <strong>$current</strong>";
    }
    ?>
</div>

<div class="board">
    <?php for ($i = 0; $i < 9; $i++): ?>
        <form method="post">
            <input type="hidden" name="cell" value="<?= $i ?>">
            <button
                type="submit"
                class="cell <?= strtolower($board[$i]) ?>"
                <?= ($board[$i] !== '' || $gameOver) ? 'disabled' : '' ?>
            >
                <?= htmlspecialchars($board[$i]) ?>
            </button>
        </form>
    <?php endfor; ?>
</div>

<a href="?reset=1" class="reset-btn">Нова гра</a>

</body>
</html>