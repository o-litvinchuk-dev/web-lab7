<?php
session_start();

if (!isset($_SESSION['board']) || isset($_GET['reset'])) {
    $_SESSION['board'] = array(
        array('', '', ''),
        array('', '', ''),
        array('', '', '')
    );
}

if (isset($_GET['i']) && isset($_GET['j'])) {
    $i = (int)$_GET['i'];
    $j = (int)$_GET['j'];

    if ($_SESSION['board'][$i][$j] == '') {
        $_SESSION['board'][$i][$j] = 'X';

        for ($x = 0; $x < 3; $x++) {
            for ($y = 0; $y < 3; $y++) {
                if ($_SESSION['board'][$x][$y] == '') {
                    $_SESSION['board'][$x][$y] = 'O';
                    break 2;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Хрестики-нулики</title>
</head>
<body>
    <h2>Гра «Хрестики-нулики»</h2>
    <table cellspacing="10">
        <?php for ($i = 0; $i < 3; $i++): ?>
            <tr>
                <?php for ($j = 0; $j < 3; $j++): ?>
                    <td style="width:60px;height:60px;text-align:center;border:1px solid black;font-size:32px;">
                        <?php if ($_SESSION['board'][$i][$j] == ''): ?>
                            <a href="?i=<?=$i?>&j=<?=$j?>" style="display:block;width:100%;height:100%;text-decoration:none;">&nbsp;</a>
                        <?php else: ?>
                            <?= $_SESSION['board'][$i][$j] ?>
                        <?php endif; ?>
                    </td>
                <?php endfor; ?>
            </tr>
        <?php endfor; ?>
    </table>

    <br>
    <a href="?reset=1">Перезапустити гру</a>
</body>
</html>