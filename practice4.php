<?php
$num = isset($_GET['num']) ? (int)$_GET['num'] : 10;
if ($num < 1) {$num = 1;}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title> Practice 4</title>
        <link rel="stylesheet" href="practice4css.css">     
    </head>
    <body>
         <h1> EECS 348 Lab 3 Practice 4</h1>
         <form method="get">
            <label> Enter a number:
                <input type="number" name="num" min="1" value="<?php echo $num; ?>">
            </label>
            <button type="submit"> Generate Table</button>
            </form>
            <table border="1" cellpadding="6">
                <tr>
                    <th>x</th>
                    <?php
                    for ($col =1; $col <= $num; $col++) {
                        echo "<th>$col</th>";
                    }
                    ?>
                </tr>
                <?php
                for ($row = 1; $row <= $num; $row++) {
                    echo "<tr>";
                    echo "<th>$row</th>";
                    for ($col = 1; $col <= $num; $col++) {
                        $product = $row * $col;
                        echo "<td>$product</td>";
                    }
                    echo "</tr>";
                }
                ?>
            </table>
    </body>
</html>