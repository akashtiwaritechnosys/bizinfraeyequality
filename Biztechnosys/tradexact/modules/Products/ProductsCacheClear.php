<?php

function handleProductsCacheClear($entityData) {
    $folder_path = 'modules/Mobile/api/ws/apicache/need';
    $dir = new DirectoryIterator(dirname($folder_path));
    foreach ($dir as $fileinfo) {
        if (!$fileinfo->isDot()) {
            unlink($fileinfo->getPathname());
        }
    }
}
