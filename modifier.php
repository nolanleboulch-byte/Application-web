<?php
// 1. Initialisation
require_once "includes/fonctions.php";

$erreurs = [];          // messages d'erreur à afficher 



$id= $_GET["id"]?? 0;

$toutes=lire();
$ressource=null;
foreach($toutes as $doc){
	if ($doc["id"]==$id){
		$ressource=$doc;
		break;
	}
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 2. Récupérer les saisies du formulaire
    //    (pour pouvoir les réafficher en cas d'erreur)
    $type        = getDocumentById($id)["type"] ?? "";
    $titre       = trim($_POST["titre"] ?? "");
    $motsCles    = trim($_POST["mots-cles"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $url         = trim($_POST["url"] ?? "");

    // 3. Vérifier les saisies
  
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
	

    // 4. S'il n'y a aucune erreur :
    //    - téléverser le fichier (si document)
    //    - enregistrer la ressource
    //    - rediriger vers la liste
    //    Sinon : on continue, la page se réaffiche avec les erreurs.
    if (empty($erreurs)) {

		$id=modifier($id,$_POST);
		if ($type=="document" && $_FILES["fichier"]["size"]!=0) {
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

$doc=getDocumentById($id);

?>

<!Doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Modifier</title>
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
	<form action="modifier.php?id=<?= $_GET['id'] ?>" method="POST" enctype="multipart/form-data">
	<p>Titre: <input type="texte" name="titre" value="<?= $doc["titre"] ?? "" ?>"/>
	<p>Description:<input type="texte" name="description" value="<?= $doc["description"] ?? "" ?>"/>
	<p> Mots-clés:<input type="texte" name="mots-cles" value="<?= $doc["mots-cles"] ?? "" ?>"/>
	<p> Lien:<input type="texte" name="url"/ value="<?= $doc["url"] ?? "" ?>">
	<p>Fichier:<input type="file" name="fichier"/>
	<?php
	$chemin=$doc['type']=='document' ? "uploads/".$doc['fichier'] : $doc['url'];
		echo '<a href="'.$chemin.'"target="_blank">Voir </a>';
	?>
	<p> Date:<input type="Date" name="date"/ value="<?= $doc["date"] ?? "" ?>">
	
	<input type="submit" value="Enregister"/>
</form>

</body>
</html>