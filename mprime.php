<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    <?php
    $a=$_POST["n1"];
    $b=$_POST["n2"];
    class mutuallyprimechecker
    {
        private int $a;
        private int $b;

        public function __construct(int $a,int $b)
        {
            $this->a=$a;
            $this->b=$b;
    
        }
        public function mprime(){
            if($this->a<$this->b){
                $limit=$this->a;
            }else{
                $limit=$this->b;
            }
            $flag=true;

            for($i=2;$i<=$limit;$i++)
            {
                if($this->a%$i==0 && $this->b%$i==0){
                    $flag=false;
                }
            }
            if ($flag==true)
            {
                echo"<h2>Mutually Prime</h2>";
            }
            else{
                echo"<h2>Not Mutually Prime</h2>";
            }
        }

    }
    $checker = new mutuallyprimechecker($a, $b);
    $checker->mprime();

    ?>
</body>
</html>