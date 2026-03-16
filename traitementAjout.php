<?php
require_once('data.php');

$ajout = $_POST['ajout'] ?? '';

if ($ajout == 'add_artcle') {
    $newArticle = [
        'id' => (count($_SESSION['article'])+1),
        'titre' => $_POST['titre'],
        'categorie' => $_POST['categorie'],
        'contenue' => $_POST['contenue']
    ];
    $_SESSION['articles'][] = $newArticle;
    header("Location:".WEBROOT."?page=listeArticle");
    exit(); 
}

