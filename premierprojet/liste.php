<! DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste d'Éléments</title>
</head>
<body>
<h1>Ma Liste d'Élements</h1>
<?php
$elements = array("Pomme", "Banane", "Cerise", "Datte", "Orange", "Fraise");
echo "<ul>";
foreach ($elements as $element) {
echo "<li>$element</li>";
 }
echo "</ul>";
?>
</body>
</html>