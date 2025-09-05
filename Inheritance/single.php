<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
// Base Class (Parent Class)
class First {
    public $a;
    public $b;

    // Constructor of Parent Class
    public function __construct($x, $y) {
        $this->a = $x;
        $this->b = $y;
    }

    // Method of Parent Class
    public function show() {
        echo "Value of a = " . $this->a . "<br>";
        echo "Value of b = " . $this->b . "<br>";
    }
}

// Derived Class (Child Class)
class Addition extends First {
    public $c;

    // Constructor of Child Class
    public function __construct($m, $n, $p) {
        $this->a = $m;
        $this->b = $n;
        $this->c = $p;
    }

    // Method of Child Class
    public function add() {
        $z = $this->a + $this->b + $this->c;
        echo "Result = " . $z . "<br>";
    }
}

// Object Creation
$obj = new Addition(10, 20, 30);
$obj->show();
$obj->add();
?>

</body>
</html>