<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
// Interface
interface First {
    public function display();
    public function add();
}

// Implementing Class
class Addition implements First {
    private $a;
    private $b;

    public function display() {
        echo "Inherited from First <br>";
    }

    public function add() {
        $c = $this->a + $this->b;
        echo "Result = " . $c . "<br>";
    }

    public function assign($x, $y) {
        $this->a = $x;
        $this->b = $y;
    }
}

// Object Creation
$obj = new Addition();
$obj->assign(10, 20);
$obj->add();
$obj->display();
?>

</body>
</html>