$<?php 
$a = 10;
$b = 9;
$nbmin = 0;
$nbmin = ($a<$b) ? $a : $b;
echo "le nbr min est : " . $nbmin;

echo " <br /> la boucle while <br />";
$num =1;
while ($num <= 10){
    echo $num . "<br />";
    $num++;
} while ($num <= 10);
echo " <br /> la boucle do while <br />";
$num = 1;
do {
    echo $num . "<br />";
    $num++;
} while ($num <=10);
    
    echo " 
    <br /> la boucle For <br />";
    for ($num = 0 ; $num <= 10 ; $num++){
        
        
            echo $num. '<br>';
            if ($num = 5)
            {
                break;
            }
        }
        echo " <br /> la boucle function <br />";

        function palinidrome ($chaine)
        {
            $chaine1="";
            for ($i=strlen($chaine);$i=0;$i--)
                {
            $chaine1=$chaine1.substr($chaine,$i,1);
            }
            if ($chaine==$chaine1)
                return 1;
            else
                return 0;
        } 
        //appel de la fonction 
        $s="colloc";
        if  


        echo " <br />matrice <br />";
        $matrice [0] = array ('x','o','x');
        $matrice = arry ();
        $matrice [0] = array ('x','o','x');
        $matrice [1] = array ('x','x','o');
        $matrice [2] = array ('x','o','o');


        $cars = array (
array ("Volvo",22,18), 
array ("BMW", 15, 13),
 array ("Saab", 5,2) ,
  array ("Land Rover", 17, 15)
) ;
for ($row = 0; $row < 4; $row++) {
     echo "<p><b>Row number $row</b></p>";
     echo "<ul>";
}
for ($col = 0; $col < 3; $col++) { 
    echo "<1i>". $cars [$row] [$co1]."</li>";
    echo "</ul>";
}
        ?>
    