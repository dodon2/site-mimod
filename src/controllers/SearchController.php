<?php

class SearchController {
    private $aiGenerator;
    private $modModel;
    private $queryModel;
    private $modService;

    public function __construct($aiGenerator, $modModel, $queryModel, $modService) {
        $this->aiGenerator = $aiGenerator;
        $this->modModel = $modModel;
        $this->queryModel = $queryModel;
        $this->modService = $modService;
    }

    public function handleSearch($query, $userId) {
        $aiResult = $this->aiGenerator->generateMod($query);
        if ($aiResult) {
            $zipFile = $this->modService->createZip($aiResult);
            $modId = $this->modModel->create(
                $aiResult['title'],
                $aiResult['description'],
                $aiResult['type'],
                null, // preview_image
                $zipFile,
                $userId
            );
            $this->queryModel->save($userId, $query, $modId);
            return $this->modModel->findById($modId);
        }
        return null;
    }
}
