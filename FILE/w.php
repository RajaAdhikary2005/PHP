<?php
$file=fopen("ab.txt","a");
fwrite($file,"MY name is raja .");
echo"file created";
fclose($file);

?>