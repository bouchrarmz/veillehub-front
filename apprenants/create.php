<?php

require __DIR__ . "/../config/database.php";
$nom_prenom="";
$email="";
$class="";
$err=[];
if($_SERVER['REQUEST_METHOD']=== 'POST'){
$nom_prenom= trim($_POST['nom']);
$email=trim($_POST['email']);
$class= $_POST['classe'];
if ($nom_prenom ===''){
    $err[]='le nom est obligatoire ';
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false){
$err[]='email invalide ';
}
if (count($err)===0){
    $pdo->exec("INSERT INTO apprenants (Nom_prenom , Email , Classe) values
     ('$nom_prenom','$email','$class')" );
      header('Location: index.php?message=ajout');
exit;
}
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un apprenant · VeilleHub</title>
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
        <h1>Ajouter un apprenant</h1>
        <p class="subtitle">Inscrire un apprenant dans VeilleHub.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
 <?php if(count($err)!= 0) : ?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach($err  as $e ) :?>
        <li> <?= $e ?></li>
        <?php endforeach ;?>
    </ul>
</div>
<?php endif ; ?>
<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div class="form-row">
            <div>
                <label for="nom">Nom et Prénom</label>
                <input type="text" id="nom" name="nom" value="">
            </div>
           
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="" placeholder="prenom.nom@example.com">
        </div>

        <div>
            <label for="classe">Classe <span class="hint">(A1 par défaut)</span></label>
            <input type="text" id="classe" name="classe" value="A1">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../apprenants/index.html">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
