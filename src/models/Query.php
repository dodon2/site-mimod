<?php

class Query {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function save($user_id, $search_query, $result_mod_id) {
        $stmt = $this->db->prepare("INSERT INTO queries (user_id, search_query, result_mod_id) VALUES (?, ?, ?)");
        return $stmt->execute([$user_id, $search_query, $result_mod_id]);
    }

    public function getByUser($user_id) {
        $stmt = $this->db->prepare("SELECT q.*, m.title FROM queries q LEFT JOIN mods m ON q.result_mod_id = m.id WHERE q.user_id = ? ORDER BY q.created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }
}
