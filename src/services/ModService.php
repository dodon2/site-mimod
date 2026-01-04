<?php

class ModService {
    public function createZip($modData) {
        $filename = 'mod_' . time() . '.zip';
        $path = UPLOADS_DIR . $filename;
        
        if (!file_exists(UPLOADS_DIR)) {
            mkdir(UPLOADS_DIR, 0777, true);
        }

        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CREATE) === TRUE) {
            $zip->addFromString('info.txt', "Mod: " . $modData['title'] . "\nDescription: " . $modData['description']);
            // Add more files as needed for a real MC mod structure
            $zip->close();
            return $filename;
        }
        return null;
    }
}
