<?php
    define("WEBROOT","http://localhost:8003/");
    require_once('data.php');
    
    $page=$_REQUEST['page']??'listeArticle';
    if ($page=='listeArticle') {
        $articles = getAllArticles();
        require_once('listeArticle.php');
    } elseif ($page=='ajoutArticle') {
        require_once "traitementAjout.php";
        require_once('ajoutArticle.php');
    } elseif ($page=='detailArticle') {
        $id = $_GET['id'] ?? null ; 
        $articles = getArticleById($id);
        require_once('detailArticle.php');
    }elseif ($page=='supprimer') {
        $id = $_GET['id'] ?? null ; 
        if ($id>0) {
            
            deleteArticles($id);
        }
        header("Location:".WEBROOT."?page=listeArticle");
        exit();
    } 
    else {
        echo "page introuvable";
    }
