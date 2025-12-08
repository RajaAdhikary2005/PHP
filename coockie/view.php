<?php
$record=isset($_COOKIE['record'])?unserialize($_COOKIE['record']):[];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>view cookie</title>
</head>
<body>
  <?  if(!empty($record)):?>
    <table>        
        <tr>
            <th>Name</th>
            <th>Age</th>
        </tr>
        <?php foreach($record as $row):?>
        <tr>
            <td><?=htmlspecialchars($row['name']);?></td>
            <td><?=htmlspecialchars($row['age']);?></td>
        </tr>
        <?php endforeach;?>
        </table>
       <? else: ?>
            <?echo"no coockie found";?>
        <?endif;?>
    
</body>
</html>