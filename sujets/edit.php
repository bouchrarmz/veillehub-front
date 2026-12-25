<?php
require __DIR__ . '/../config/database.php';
$id= $_GET['id'];

if($_SERVER['REQUEST_METHOD']=== 'POST'){
$titre = trim($_POST['titre']);
$Catgorie = $_POST['Catgorie'];
var_dump($Catgorie);
$Difficulte= $_POST['difficulte'];
$Description_s=$_POST['Description_s'];
$formateur_id =(int) $_POST['Formateur_id'];
$pdo->query("UPDATE sujets SET titre ='$titre' , Catgorie = '$Catgorie' , Difficulte ='$Difficulte' 
, Description_s = '$Description_S' ,Formateur_id ='$formateur_id' where id = $id");
header("Location: index.php");
exit;
}

?>
<?php
$sujets=$pdo->query("SELECT sujets.* formateurs.nom_prenom, formateur.id from sujets left join formateurs on for where id = $id")->fetch();
// var_dump($sujets);
$formateur=$pdo->query("SELECT nom_prenom, id from formateurs where id = $id ")->fetchAll();


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un sujet · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Modifier un sujet</h1>
        <p class="subtitle">Mettre à jour les informations du sujet.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <li>La difficulté doit être 1, 2 ou 3.</li>
    </ul>
</div>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <input type="hidden" name="id" value="1">

        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?php $sujets['titre']?>">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                   
                    <option value="front" <?= $sujets['Catgorie'] == 'front' ? 'selected' : '' ?>>Frontend</option>
                    <option value="back" <?= $sujets['Catgorie'] == 'back' ? 'selected' : '' ?>>Backend</option>
                    <option value="bdd" <?= $sujets['Catgorie'] == 'bdd' ? 'selected' : '' ?>>Base de données</option>
                    <option value="outils" <?= $sujets['Catgorie'] == 'outils' ? 'selected' : '' ?>>Outils</option>
                    <option value="soft_skills" <?= $sujets['Catgorie'] == 'soft_skills'  ? 'selected' : '' ?>>Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="1" > 1 · Facile</option>
                    <option value="2">2 · Moyen</option>
                    <option value="3">3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label><a href=""></a>
            <select id="formateur_id" name="formateur_id">
                 <?php foreach ($formateur as $f): ?>
            <option value="<?= $sujets['formateur_id'] ?>" <?= ($f['id'] == $sujets['formateur_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($f['nom']) ?>
            </option>
        <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description">Image, conteneur, docker run, docker ps, docker exec.</textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
