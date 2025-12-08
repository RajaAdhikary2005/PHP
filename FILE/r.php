<?php
$file=fopen("ab.txt","r");
echo fread($file,filesize("ab.txt"));
fclose($file);

?>