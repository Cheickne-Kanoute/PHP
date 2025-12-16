<?php
/**
 * Script de migration pour corriger les données encodées en HTML
 * 
 * Ce script applique html_entity_decode() sur tous les textes encodés
 * dans les tables categories et articles pour les remettre en texte brut.
 * 
 * ⚠️ IMPORTANT : Faire une sauvegarde de la base de données avant d'exécuter ce script !
 * 
 * Usage : php migrate_fix_html_entities.php
 */

require_once __DIR__ . '/config/Database.php';

$database = new Database();
$conn = $database->connect();

if (!$conn) {
    die("Erreur : Impossible de se connecter à la base de données.\n");
}

echo "=== Migration : Correction des entités HTML ===\n\n";

try {
    // Traitement des catégories
    echo "1. Traitement des catégories...\n";
    $query = "SELECT id, nom, description FROM categories";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $updateQuery = "UPDATE categories SET nom = :nom, description = :description WHERE id = :id";
    $updateStmt = $conn->prepare($updateQuery);
    
    $categoriesUpdated = 0;
    foreach ($categories as $categorie) {
        $nomOriginal = $categorie['nom'];
        $descriptionOriginal = $categorie['description'];
        
        // Décoder les entités HTML
        $nomDecoded = html_entity_decode($nomOriginal, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $descriptionDecoded = html_entity_decode($descriptionOriginal, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        // Ne mettre à jour que si le contenu a changé
        if ($nomOriginal !== $nomDecoded || $descriptionOriginal !== $descriptionDecoded) {
            $updateStmt->execute([
                ':id' => $categorie['id'],
                ':nom' => $nomDecoded,
                ':description' => $descriptionDecoded
            ]);
            $categoriesUpdated++;
            echo "   ✓ Catégorie ID {$categorie['id']} : \"{$nomOriginal}\" → \"{$nomDecoded}\"\n";
        }
    }
    echo "   → {$categoriesUpdated} catégorie(s) mise(s) à jour.\n\n";
    
    // Traitement des articles
    echo "2. Traitement des articles...\n";
    $query = "SELECT id, titre, contenu, categorie FROM articles";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $updateQuery = "UPDATE articles SET titre = :titre, contenu = :contenu, categorie = :categorie WHERE id = :id";
    $updateStmt = $conn->prepare($updateQuery);
    
    $articlesUpdated = 0;
    foreach ($articles as $article) {
        $titreOriginal = $article['titre'];
        $contenuOriginal = $article['contenu'];
        $categorieOriginal = $article['categorie'];
        
        // Décoder les entités HTML
        $titreDecoded = html_entity_decode($titreOriginal, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $contenuDecoded = html_entity_decode($contenuOriginal, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $categorieDecoded = html_entity_decode($categorieOriginal, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        // Ne mettre à jour que si le contenu a changé
        if ($titreOriginal !== $titreDecoded || 
            $contenuOriginal !== $contenuDecoded || 
            $categorieOriginal !== $categorieDecoded) {
            $updateStmt->execute([
                ':id' => $article['id'],
                ':titre' => $titreDecoded,
                ':contenu' => $contenuDecoded,
                ':categorie' => $categorieDecoded
            ]);
            $articlesUpdated++;
            $titrePreview = mb_substr($titreDecoded, 0, 50);
            echo "   ✓ Article ID {$article['id']} : \"{$titrePreview}...\"\n";
        }
    }
    echo "   → {$articlesUpdated} article(s) mis(es) à jour.\n\n";
    
    echo "=== Migration terminée avec succès ! ===\n";
    echo "Total : {$categoriesUpdated} catégorie(s) et {$articlesUpdated} article(s) corrigé(s).\n";
    
} catch (PDOException $e) {
    echo "ERREUR : " . $e->getMessage() . "\n";
    exit(1);
}

