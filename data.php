<?php
session_start();
session_destroy();
session_start();
if (!isset($_SESSION['articles'])) {
    $_SESSION['articles'] =[
        [
            "id" => 1,
            "titre" => "iPhone 15 Pro", 
            "categorie" => "Électronique", 
            "contenu" => "Le dernier smartphone d'Apple avec un châssis en titane."
        ],
        [
            "id" => 2,
            "titre" => "Le Guide du Télétravail", 
            "categorie" => "Blog", 
            "contenu" => "Conseils pour rester productif et organisé chez soi."
        ],
        [
            "id" => 3,
            "titre" => "Cafetière Italienne", 
            "categorie" => "Maison", 
            "contenu" => "Un classique pour préparer un café expresso savoureux."
        ],
        [
            "id" => 4,
            "titre" => "Running Shoes", 
            "categorie" => "Sport", 
            "contenu" => "Chaussures légères idéales pour le marathon et le sprint."
        ],
        [
            "id" => 5,
            "titre" => "MacBook Air M2", 
            "categorie" => "Informatique", 
            "contenu" => "L'ordinateur portable ultra-fin avec la puissance de la puce M2."
        ]
        
    ];
}

if(!isset($_SESSION['categories'])){
    $_SESSION['categories'] = [
        "Électronique",
        "Maison & Jardin",
        "Sports & Loisirs",
        "Mode",
        "Informatique",
        "Beauté"
    ];
}

function getAllArticles():array {
    return $_SESSION['articles']??[];
}


function getArticleById(int $id) {
    if (isset($_SESSION['articles'][$id])) {
        return $_SESSION['articles'][$id];
    }
    return null; 
}

function deleteArticles(int $id): void {
    $articles = getAllArticles();
    foreach ($articles as $key => $article) {
        if ($article['id'] == $id) {
            unset($articles[$key]);
            $_SESSION['articles'] = $articles;
        }
    }
}

?>
