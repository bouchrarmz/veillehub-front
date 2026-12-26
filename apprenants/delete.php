<?php
require __DIR__ . '/../config/database.php';
try {
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   $id= (int)$_POST['id'];
   $pdo->exec("DELETE FROM apprenants where id= $id");
}
header('Location: index.php?message=suppression');
exit;
} 
catch (PDOException $e){
 header('Location: index.php?message=erreur');
    exit;
}
?>