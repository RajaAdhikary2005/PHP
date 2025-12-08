<?php
$file="ab.txt";
if (file_exists($file)){
    unlink($file);
    echo"file deleted";
}else{
    echo"file not found";
}

?>