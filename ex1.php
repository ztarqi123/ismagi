<?php 
echo "<h3>Partie 1 : Tableau Indexé</h3>"; 
 // 1. Création en une seule instruction avec array() 
 $notes = array("do", "ré", "mi", "fa", "sol", "la", "si", "do");  
 // Création élément par élément avec $tableau[] = valeur
  $notesAjout = [];
  $notesAjout[] = "do";
  $notesAjout[] = "ré";
  $notesAjout[] = "mi"; 
  $notesAjout[] = "fa";
  $notesAjout[] = "sol";
  $notesAjout[] = "la";
  $notesAjout[] = "si";
  $notesAjout[] = "do";

// 2. Parcours du tableau avec foreach 
echo "<strong>Affichage avec foreach :</strong><br>"; 
foreach ($notes as $note) {    
     echo $note . "<br>";
      } 
// Affichage avec implode()
echo "<br><strong>Affichage avec implode() :</strong><br>";
echo implode("<br>", $notes); 
?> 