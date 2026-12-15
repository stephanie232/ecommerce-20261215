<?php

    class CategorieModel
    {
        public static function liste_categories(): array
        {
            $sql = "SELECT * FROM categorie ORDER BY id";

            $categories = Flight::db()->query($sql)->fetchAll();

            return $categories;
        }
    }
?>
