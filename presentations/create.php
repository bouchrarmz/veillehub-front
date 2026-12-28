

<?php
$err=[];
$date='';
$sujet='';
$apprenet='';
if( $_SERVER['REQUEST_METHOD']=== 'POST'){
$date=$_POST['date_presentation'];
$sujet=$_POST['sujet_id'];
$apprenet=['apprenant_id"'];
 if($sujet==='')
    {
     $err[]='la date est obligatoire ';
    }
    if($sujet===''){
      $err[]='merci de seclictoiner le sujet ';
    }
    if($apprenet){
   $err[]='merci de seclictoiner l apprenant ';
    }
    if(count($err)===0){



    
$pdo->exec("INSERT INTO   presentations (sujet, Date_présentation,  apprenant_id) VALUES
(sujet='$sujet', Date_présentation =$date, apprenant_id='$apprenet'");
    }
}


?>
<?php
$app = $pdo->query("SELECT * FROM apprenants")->fetchAll();

$sujets = $pdo->query("SELECT * FROM sujets")->fetchAll();


?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planifier une présentation · VeilleHub</title>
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
        <h1>Planifier une présentation</h1>
        <p class="subtitle">Choisir un apprenant, un sujet et une date.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <li>Cet apprenant a déjà présenté ce sujet.</li>
    </ul>
</div>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div class="form-row">
            <div>
                <label for="apprenant_id">Apprenant</label>
                
                <select id="apprenant_id" name="apprenant_id">
                    <?php foreach($app as $a) :?>
                    <option value="">— Choisir un apprenant —</option>
                    <option value="<?= $a['id']?>"><?= $a['titre']?></option>
                    <?php endforeach ;?>
                </select>
            </div>
            <div>
                <label for="sujet_id">Sujet</label>
                <select id="sujet_id" name="sujet_id">
                    <?php foreach($sujets as $s) :?>
                    <option value="">— Choisir un sujet —</option>
                    <option value="<?= $s['id']?>"><?= $s['titre']?></option>
                   <?php endforeach ;?>
                </select>
            </div>
        </div>

        <div>
            <label for="date_presentation">Date de la présentation</label>
            <input type="date" id="date_presentation" name="date_presentation" value="">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Planifier</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
