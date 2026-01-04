<?php

class ModController {
    private $modModel;

    public function __construct($modModel) {
        $this->modModel = $modModel;
    }

    public function listMods($filter = null) {
        return $this->modModel->getAll($filter);
    }

    public function getMod($id) {
        return $this->modModel->findById($id);
    }
}
