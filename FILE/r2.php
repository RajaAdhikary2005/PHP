<?php
    $file=fopen("ab.txt","r");
    while(!feof($file)){
        echo fgets($file)."<br>";
    }
    fclose($file);
?>