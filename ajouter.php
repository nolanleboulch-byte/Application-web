<?php
// 1. Initialisation
require_once "includes/fonctions.php";

$erreurs = [];          // messages d'erreur à afficher 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 2. Récupérer les saisies du formulaire
    //    (pour pouvoir les réafficher en cas d'erreur)
    $type        = $_POST["type"] ?? "";
    $titre       = trim($_POST["titre"] ?? "");
    $motsCles    = trim($_POST["mots-cles"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $url         = trim($_POST["url"] ?? "");
	$date         = trim($_POST["date"] ?? "");

    // 3. Vérifier les saisies
    //    - champs obligatoires selon le type de ressource
    //    - extension du fichier (si document)
    //    Chaque problème ajoute un message au tableau des erreurs.
    if ($type != "document" && $type != "favori") {
        $erreurs[] = "Le type de ressource est invalide.";
	}
	if (empty($titre)) {
        $erreurs[] = "Le titre n'est pas renseigné.";
	}
	if (empty($motsCles)) {
        $erreurs[] = "Les mots clés ne sont pas renseigner";
	}
	if ($type=="favori"&& empty($url)) {
        $erreurs[] = "L'url n'est pas renseigné";
	}
	if (empty($description)) {
        $erreurs[] = "Il n'y a pas de description";
    }
	if ($type=="document" && $_FILES["fichier"]["size"]==0){
		$erreurs[] = "Il n'y a pas de fichier";
	}

    // 4. S'il n'y a aucune erreur :
    //    - téléverser le fichier (si document)
    //    - enregistrer la ressource
    //    - rediriger vers la liste
    //    Sinon : on continue, la page se réaffiche avec les erreurs.
    if (empty($erreurs)) {
		$id=ajouter($_POST);
		if ($type=="document") {
			$ext= strtolower(pathinfo($_FILES['fichier']['name'], PATHINFO_EXTENSION));
			$destination = 'uploads/document_'.$id.'.'.$ext ;
			if (move_uploaded_file($_FILES['fichier']['tmp_name'], $destination)) {
				modifier($id, ["fichier"=>'document_'.$id.'.'.$ext]);
				echo "Fichier uploadé et déplacé avec succès !";
			} else {
				echo "Erreur lors du déplacement du fichier.";
			}
		}
		header("Location: index.php");
		exit;
    }
	
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Ajouter</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <!-- Afficher les erreurs s'il y en a (une liste, par exemple) -->
<?php
	if(!empty($erreurs)){
		foreach($erreurs AS $err){
			echo $err.'<br>';
		}
	}
?>
    <!-- Le formulaire :
         - un seul formulaire pour les deux types
         - valeurs saisies réaffichées
         - attention à l'attribut enctype pour l'envoi de fichier -->
	<form action="ajouter.php" method="POST" enctype="multipart/form-data">
	<input type="radio" name="type" value="document">Document
	<input type="radio" name="type" value="favori">Favoris
	<p>Titre: <input type="texte" name="titre" value="<?= $titre ?? "" ?>"/>
	<p>Description:<input type="texte" name="description" value="<?= $description ?? "" ?>"/>
	<p> Mots-clés:<input type="texte" name="mots-cles" value="<?= $motsCles ?? "" ?>"/>
	<p> Lien:<input type="texte" name="url"/ value="<?= $url ?? "" ?>">
	<p>Fichier:<input type="file" name="fichier"/>
	<p> Date:<input type="Date" name="date"/ value="<?= $date ?? "" ?>">
	
	<input type="submit" value="valider"/>
</form>

    <!-- Script de bascule : afficher le champ fichier ou le champ URL selon le type
         (penser à l'état du formulaire au chargement de la page) -->
</body>
</html>