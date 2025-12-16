<?php
    require_once __DIR__ . '/../../config/Database.php';

    // $db = new Database();
    // $conn = $db->connect();

    class Post{

        private $conn;

        function __construct(){
            $database = new Database();
            $this->conn = $database->connect();
        }

        // Derniers articles pour la page d'accueil
        function get_home_articles($limit = 6) {
            $sql = "SELECT * FROM articles ORDER BY id DESC LIMIT :limit";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // Recuperer le recent post
        function get_last_post(){
            $query = 'SELECT id, titre, contenu, thumbnail FROM articles ORDER BY id DESC LIMIT 1';
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            return $stmt->fetch();
        }

        // Recuperer un article par id
        function get_article_by_id($id){
            $query = 'SELECT * FROM articles WHERE id = ?';
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);

            return $stmt->fetch();
        }

        // Recuperer les articles par categories
        function get_articles_by_categorie($categorie){
            $query = 'SELECT * FROM articles WHERE categorie = ?';
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$categorie['nom']]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // Recuperer le nom d'une categorie par id
        function get_categorie_name($id){
            $query = 'SELECT nom FROM categories WHERE id = ?';
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);

            return $stmt->fetch();
        }

        // Recuperer les articles similaires (même catégorie, excluant l'article actuel)
        function get_similar_articles($categorie, $exclude_id, $limit = 2){
            $query = 'SELECT * FROM articles WHERE categorie = ? AND id != ? ORDER BY id DESC LIMIT ' . (int)$limit;
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$categorie, $exclude_id]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // Barre de recherche
        function search($query){
            $sql = "SELECT * FROM articles WHERE titre LIKE :query";
            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(':query', '%' . $query . '%', PDO::PARAM_STR);

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        //Publier un commentaire
        function publish_comment($article_id, $auteur, $contenu){
            $sql = 'INSERT INTO commentaires (article_id, auteur, contenu) VALUES (:article_id, :auteur, :contenu)';
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':article_id' => $article_id,
                ':auteur' => $auteur,
                ':contenu' => $contenu
            ]);
        }

        //Récupérer les commentaires d’un article
        public function get_comments($post_id) {
            $sql = "SELECT * FROM commentaires WHERE article_id = :article_id ORDER BY date_commentaire DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':article_id' => $post_id]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

?>