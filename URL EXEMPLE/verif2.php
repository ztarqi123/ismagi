<?php
$str="<h1>hello".$_post["nom"]."</h1>";
switch($_post["couleur"])
{
    case "r":
        $cfond="rgb(255, 0, 0)"; break;
    case "g":
        $cfond="rgb(0, 255, 0)"; break;
    case "b":
        $cfond="rgb(0, 0, 255)"; break;
}
?>

<html>
<head>
    <title>Form</title>
</head>
<body style="background: <? echo $Cfond; ?>">
    <?php echo $str; ?>
</body>
</html>