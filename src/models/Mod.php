<?php

class Mod {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function create($title, $description, $type, $preview_image, $mod_file, $user_id) {
        $stmt = $this->db->prepare("INSERT INTO mods (title, description, type, preview_image, mod_file, user_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $type, $preview_image, $mod_file, $user_id]);
        return $this->db->lastInsertId();
    }

    public function getAll($filter = null, $sort = 'created_at', $order = 'DESC') {
        $query = "SELECT * FROM mods";
        $params = [];
        if ($filter) {
            $query .= " WHERE type = ?";
            $params[] = $filter;
        }
        $query .= " ORDER BY $sort $order";
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM mods WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getFavorites($user_id) {
        $stmt = $this->db->prepare("SELECT m.* FROM mods m JOIN favorites f ON m.id = f.mod_id WHERE f.user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }
}
