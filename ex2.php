<?php
 echo "<h3>Partie 2 : Tableau Multidimensionnel</h3>";  
 // 1. Création du tableau à deux dimensions\
  $notesFreq = [   
 ["do", "1"],   
 ["ré", "9/8"],   
 ["mi", "5/4"],   
 ["fa", "4/3"],    
 ["sol", "3/2"],  
 ["la", "5/3"],   
 ["si", "15/8"], 
 ["do", "2"] 
 ]; 
  // 2. Parcours du tableau avec une boucle for 
  for ($i = 0; $i < count($notesFreq); $i++) { 
  echo $notesFreq[$i][0] . " = " . $notesFreq[$i][1] . "<br>";
 }
 ?> 