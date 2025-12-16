<?php
    session_start();
    require_once __DIR__ . '/../../config/Database.php';

    // $db = new Database();
    // $conn = $db->connect();

    class Admin {
        private $conn;

        public function __construct() {
            $database = new Database();
            $this->conn = $database->connect();
        }

        // Fonction de connexion amdin
        public function login($username, $password){
            $query = 'SELECT * FROM admins WHERE username = :username';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);

            $stmt->execute();

            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if($admin && password_verify($password, $admin['password'])){
                return $admin;
            }else{
                return false;
            }
        }

        // Deconnexion admin
        public function logout(){
            session_unset();
            session_destroy();
        }

        // Ajouter une categorie
        public function add_categorie($nom, $description){
            $query = 'INSERT INTO categories (nom, description) VALUES (:nom, :description)';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':description', $description);

            $success = $stmt->execute();

            if($success){
                return[
                    'status' => true,
                    'message' => 'Catégorie ajoutée avec succès ✅'
                ];
            }else{
                return[
                    'status' => false,
                    'message' => 'Erreur lors de l’insertion ❌'
                ];
            }
        }

        // Recuperer toutes les categories
        function get_all_categories(){
            $query = 'SELECT * FROM categories';
            $stmt = $this->conn->prepare($query);

            $success = $stmt->execute();

            if($success){
                return $stmt->fetchAll();
            }else{
                return false;
            }
        }

        // Modifier une categorie
        function update_categorie($id, $nom, $description){
            $query = 'UPDATE categories SET nom = :nom, description = :description WHERE id = :id';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':description', $description);

            return $stmt->execute(); // retourne true/false
        }

        // Recuperer une categorie par id
        function get_categorie_by_id($id){
            $query = 'SELECT * FROM categories WHERE id = :id';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            return $stmt->fetch();
        }

        // Suprimer une categorie
        function delete_categorie($id){
            $query = 'DELETE FROM categories WHERE id = ?';
            $stmt = $this->conn->prepare($query);
            $success = $stmt->execute([$id]);

            return $success;
        }

        // Publier une article
        function publish_post($titre, $contenu, $categorie, $date, $thumbnail){
            // S'assurer que thumbnail n'est jamais null
            if (empty($thumbnail)) {
                throw new Exception("Le champ thumbnail est requis et ne peut pas être vide");
            }
            
            $query = 'INSERT INTO articles (titre, contenu, categorie, date_pub, date_update, thumbnail) VALUES (?, ?, ?, ?, ?, ?)';
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([
                $titre,
                $contenu,
                $categorie,
                $date,
                $date,
                $thumbnail
            ]);
        }

        // Recuperer toutes les articles
        function get_all_articles(){
            $query = 'SELECT * FROM articles';
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll();
        }

        // Modifier une article
        function update_article($id, $titre, $contenu, $categorie, $date, $thumbnail = null){
            if ($thumbnail !== null) {
                $query = 'UPDATE articles SET titre = :titre, contenu = :contenu, categorie = :categorie, date_update = :date, thumbnail = :thumbnail WHERE id = :id';
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':id', $id);
                $stmt->bindParam(':titre', $titre);
                $stmt->bindParam(':contenu', $contenu);
                $stmt->bindParam(':categorie', $categorie);
                $stmt->bindParam(':date', $date);
                $stmt->bindParam(':thumbnail', $thumbnail);
            } else {
                $query = 'UPDATE articles SET titre = :titre, contenu = :contenu, categorie = :categorie, date_update = :date WHERE id = :id';
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':id', $id);
                $stmt->bindParam(':titre', $titre);
                $stmt->bindParam(':contenu', $contenu);
                $stmt->bindParam(':categorie', $categorie);
                $stmt->bindParam(':date', $date);
            }

            return $stmt->execute();
        }

        // Supprimer une article
        function delete_article($id){
            $query = 'DELETE FROM articles WHERE id = :id';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $success = $stmt->execute();

            return $success;
        }

        // Recuperer le nombre d'articles par categorie
        function get_total_article_per_categorie(){
            $query = '
                SELECT categorie, COUNT(*) AS total_articles
                FROM articles
                GROUP BY categorie;
            ';
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        //Recupurer le nombre total d'articles publiés
        function get_published_articles(){
            $query = 'SELECT count(*) as total_articles FROM articles';
            $stmt = $this->conn->prepare($query);
            $stmt ->execute();

            return $stmt->fetch();
        }

        //Recupurer le nombre total de categories
        function get_total_categories(){
            $query = 'SELECT count(*) as total_categories FROM categories';
            $stmt = $this->conn->prepare($query);
            $stmt ->execute();

            return $stmt->fetch();
        }
    }
?>