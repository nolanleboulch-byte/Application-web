<?php
	include("includes/fonctions.php");
	if($_SERVER["REQUEST_METHOD"] == "POST"){
		if($_POST["Supprimer"]== "Oui"){
			supprimer($_GET['id']);
			header("Location: index.php");
			exit;
		}
		else{
			header("Location: index.php");
			exit;
		}
	} 
?>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Supprimer</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <!-- Afficher les erreurs s'il y en a (une liste, par exemple) -->

    <!-- Le formulaire :
         - un seul formulaire pour les deux types
         - valeurs saisies réaffichées
         - attention à l'attribut enctype pour l'envoi de fichier -->
	<form action="supprimer.php?id=<?=$_GET['id']??''?>" method="POST" class="form-suppression">
	<p>Voulez-vous supprimez definitivement ce document</p>
	<label>
		<input type="radio" name="Supprimer" value="Oui">Oui
	</label>
	<label>
		<input type="radio" name="Supprimer" value="Non">Non
	</label>
	<br><br>
	<input type="submit" value="valider"/>
</form>
</body>
</html>