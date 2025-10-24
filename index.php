<?php
$heure_actuelle = date("H:i:s");
$message_bienvenue = "Bonjour, visiteur ! Le robot de bienvenue vous salue. Il est actuellement " . $heure_actuelle . ".";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Robot de Bienvenue</title>
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>
    <h1>Bienvenue !</h1>
    
    <p><?php echo $message_bienvenue; ?></p>
</body>
</html>