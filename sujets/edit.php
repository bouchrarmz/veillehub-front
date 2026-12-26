<?php
require __DIR__ . '/../config/database.php';
$id=  (int) $_GET['id'];
$err=[];
if($_SERVER['REQUEST_METHOD']=== 'POST'){
$titre = trim($_POST['titre']);
$Catgorie = $_POST['categorie'];
var_dump($Catgorie);
$Difficulte= $_POST['difficulte'];
$Description_s = $_POST['description'];
$formateur_id =(int) $_POST['formateur_id'];
if($titre===''){
    $err[] = 'le titre est obligtoire.';
}
if($Catgorie===''){
$err[] = 'Merci de choisir un Catgorie.';
}
if($Difficulte===''){
$err[] = 'Merci de choisir la Difficulte.';
}
if($formateur_id===0){
$err[] = 'Merci de choisir le formateur.';
}
if(count($err)=== 0){
$pdo->query("UPDATE sujets SET titre ='$titre' , Catgorie = '$Catgorie' , Difficulte ='$Difficulte' 
, Description_s = '$Description_s' ,Formateur_id ='$formateur_id' where id = $id");
header("Location: index.php");
exit;
}
}
echo $sujets['Description_s'] ;



?>
<?php
$sujets=$pdo->query("SELECT 
        sujets.*, 
        formateurs.Nom_prenom , Formateur_id
    FROM sujets 
    LEFT JOIN formateurs ON sujets.Formateur_id = formateurs.id 
    WHERE sujets.id = $id")->fetch();



$formateurs=$pdo->query("SELECT * from formateurs ")->fetchAll();



$formateur_id = $sujets['Formateur_id'];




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
 <?php if(count($err)!=0 ): ?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach($err as $e) :  ?>
        <li> <?= $e ?></li>
        <?php endforeach ;?>
    </ul>
</div>
<?php endif ;?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <input type="hidden" name="id" value="<?= $id?>">
        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($sujets['titre']) ?>">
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
                    <option value="1"  <?= $sujets['Difficulte'] == '1' ? 'selected' : '' ?>> 1 · Facile</option>
                    <option value="2" <?= $sujets['Difficulte'] == '2' ? 'selected' : '' ?>>2 · Moyen</option>
                    <option value="3" <?= $sujets['Difficulte'] == '3' ? 'selected' : '' ?>>3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            
            <label for="formateur_id">Proposé par</label><a href=""></a>
           



            <select id="formateur_id" name="formateur_id" style="color:black;">
                <?php foreach ($formateurs as $formateur): ?>
                    <option value="<?= $formateur['id'] ?>" <?= $formateur_id == $formateur['id'] ? 'selected' : '' ?>>
                        <?= $formateur['nom_prenom']  ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description"><?= htmlspecialchars($sujets['Description_s']) ?></textarea>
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
