<?php
require __DIR__ . '/../config/database.php';
$id= $_GET['id'];
$err=[];
if($_SERVER['REQUEST_METHOD']=== 'POST'){
    $nom_prenom= $_POST['nom'];
     $email= $_POST['email'];
     $class= $_POST['classe'];
     if ($nom_prenom ===''){
    $err[]='le nom est obligatoire ';
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false){
$err[]='email invalide ';
}
if (count($err)===0){
   $pdo->exec("UPDATE apprenants SET Nom_prenom ='$nom_prenom', Email='$email' , Classe= '$class' where id= $id");
   header("Location: index.php");
   exit;
}

}


?>
<?php 

$appr=$pdo->query("SELECT * FROM apprenants where id = $id")->fetch();

?>





<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un apprenant · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <?=  var_dump($appr)?>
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
        <h1>Modifier un apprenant</h1>
        <p class="subtitle">Mettre à jour les informations de l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.php">← Retour à la liste</a>
</div>
<?php if(count($err)!= 0) :?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach($err as $e ):?>
        <li><?php $e ?></li>
        <?php endforeach ;?>
    </ul>
</div>
<?php endif ;?>
<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <input type="hidden" name="id" value="<?= $id ; ?>">

        <div class="form-row">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= $appr['Nom_prenom']?>">
            </div>
            
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= $appr['Email']?>">
        </div>

        <div>
            <label for="classe">Classe</label>
            <input type="text" id="classe" name="classe" value="<?= $appr['Classe']?>">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
