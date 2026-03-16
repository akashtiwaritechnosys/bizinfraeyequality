<?php
include_once('include/utils/GeneralConfigUtils.php');
include_once('include/utils/GeneralUtils.php');
include 'phpqrcode/qrlib.php';

function createCustomQRCode($sourceFile, $destFile, $initials) {
    $qrImage = imagecreatefrompng($sourceFile);
    $width = imagesx($qrImage);
    $height = imagesy($qrImage);
    
    // Calculate the center position
    $centerX = $width / 2;
    $centerY = $height / 2;
    
    // IMPORTANT: Use a smaller percentage of the QR code to maintain scanning integrity
    // QR codes have built-in error correction, but modifying too much will break it
    $maxClearSize = $width / 6; 
    
    // Calculate dynamic clear area size but limit to maximum allowed
    $textLength = strlen($initials);
    $clearSize = min($maxClearSize, $width / 20 * $textLength);

    $white = imagecolorallocate($qrImage, 255, 255, 255);
    imagefilledrectangle(
        $qrImage, 
        $centerX - $clearSize/2, 
        $centerY - $clearSize/2, 
        $centerX + $clearSize/2, 
        $centerY + $clearSize/2, 
        $white
    );
    
    $black = imagecolorallocate($qrImage, 0, 0, 0);
    
    $fontFile = 'libraries/fonts/Arial.ttf';
    
    if (!file_exists($fontFile)) {
        $fontSize = 3;
        $textWidth = imagefontwidth($fontSize) * $textLength;
        $textHeight = imagefontheight($fontSize);
        $textX = $centerX - ($textWidth / 2);
        $textY = $centerY - ($textHeight / 2);
        imagestring($qrImage, $fontSize, $textX, $textY, $initials, $black);
    } else {

        $fontSize = $clearSize * 0.5; // 50% of clear area
        
        $textBox = imagettfbbox($fontSize, 0, $fontFile, $initials);
        $textWidth = $textBox[2] - $textBox[0];
        $textHeight = $textBox[1] - $textBox[7];
        
        // Check if text fits, if not reduce font size
        if ($textWidth > $clearSize * 0.8) {
            $fontSize = $fontSize * ($clearSize * 0.8) / $textWidth;
            $textBox = imagettfbbox($fontSize, 0, $fontFile, $initials);
            $textWidth = $textBox[2] - $textBox[0];
            $textHeight = $textBox[1] - $textBox[7];
        }
        
        $textX = $centerX - ($textWidth / 2);
        $textY = $centerY + ($textHeight / 2);
        
        imagettftext($qrImage, $fontSize, 0, $textX, $textY, $black, $fontFile, $initials);
    }
    
    imagepng($qrImage, $destFile);
    imagedestroy($qrImage);
}


function GenerateLocationQRCode($entity) {
    global $adb, $root_directory;

    $recordInfo = $entity->getData();

    $id = $recordInfo['id'];
    $id = explode('x', $id)[1];
    $moduleName = $entity->getModuleName();


    if ($moduleName != 'Locations') {
        return;
    }

    // Get location data from entity
    $locationName = $entity->get('block_name');
    $latitude = $entity->get('latitude');
    $longitude = $entity->get('longitude');
    
    // Handle text for display in QR code
    $locationInitials = strtoupper($locationName);
    
    $qrDirectory = $root_directory.'storage/qrcode/';
    if (!file_exists($qrDirectory)) {
        mkdir($qrDirectory, 0777, true);
    }
    
    $filename = $qrDirectory . 'location_' . $id . '.png';
    $relativePath = $filename;
    
    // Create a structured JSON format that can be easily parsed by a mobile app
    $locationDetails = json_encode([
        'location_id' => $id,
        'name' => $locationName,
        'latitude' => $latitude,
        'longitude' => $longitude,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    
    // Generate QR code with higher error correction level
    // QR_ECLEVEL_H = High (30%) error correction capability
    $tempFile = $qrDirectory . 'temp_' . $id . '.png';
    QRcode::png($locationDetails, $tempFile, QR_ECLEVEL_H, 10);
    
    createCustomQRCode($tempFile, $filename, $locationInitials);
    
    if (file_exists($tempFile)) {
        unlink($tempFile);
    }
    
    $locationData = json_encode([
        'location_id' => $id,
        'block' => $locationName,
        'latitude' => $latitude, 
        'longitude' => $longitude,
        'timestamp' => date('Y-m-d H:i:s') 
    ]);
    
    $adb->pquery(
        "UPDATE vtiger_locations SET qr_code = ? WHERE locationsid = ?",
        array($relativePath, $id)
    );

    return;
}
?>