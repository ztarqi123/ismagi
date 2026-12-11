<?php

$resultat = $_POST["Liste_Choix"] . "<br>";
$resultat .= $_POST["Zone_Texte"] . "<br>";

$cases = $_POST["Case_Cocher"] ?? [];

for ($i = 0; $i < count($cases); $i++) {
    $resultat .= $cases[$i] . "<br>";
}

echo $resultat;
<?
foreach($_REQUEST['id_langage'] as $option)
    {
        echo
    }

?>

<?php
if (isset($_post['envoi'])){
    if(
        !empty($_post['nom'])and
        !empty($_post['prenom'])and
        !empty($_post['adresse'])and
        !empty($_post['ville'])and
        !empty($_post['code'])
    )
}