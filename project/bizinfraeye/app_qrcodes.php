<?php
// File: app_qr_codes.php (place in vtiger root directory)
require_once 'config.inc.php';
require_once 'include/utils/utils.php';

// Simple authentication check
session_start();
if (!isset($_SESSION['authenticated_user_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'phpqrcode/qrlib.php';

class SimpleAppQRGenerator {
    private $iosAppUrl = 'https://apps.apple.com/in/app/infra-eye/id6740853305';
    private $androidAppUrl = 'https://play.google.com/store/apps/details?id=com.biz.infraeye';
    
    // Logo paths
    private $appStoreLogo = 'test/logo/app_store_logo.png';
    private $playStoreLogo = 'test/logo/play_store_logo.png';
    
    public function createQRCode($url, $logoPath = null) {
        // Generate base QR code
        ob_start();
        QRcode::png($url, null, QR_ECLEVEL_H, 10);
        $qrImage = ob_get_contents();
        ob_end_clean();
        
        $qrResource = imagecreatefromstring($qrImage);
        $width = imagesx($qrResource);
        $height = imagesy($qrResource);
        
        $centerX = $width / 2;
        $centerY = $height / 2;
        
        // Logo should be about 1/4 of QR code size
        $maxLogoSize = $width / 4;
        
        // Use default logo if specific logo doesn't exist
        if ($logoPath === null || !file_exists($logoPath)) {
            $logoPath = 'test/logo/logo_1(1).png'; // Your existing default logo
        }
        
        if (file_exists($logoPath)) {
            $logoInfo = getimagesize($logoPath);
            $logoMime = $logoInfo['mime'];
            
            $logoResource = null;
            switch ($logoMime) {
                case 'image/jpeg':
                case 'image/jpg':
                    $logoResource = imagecreatefromjpeg($logoPath);
                    break;
                case 'image/png':
                    $logoResource = imagecreatefrompng($logoPath);
                    break;
                case 'image/gif':
                    $logoResource = imagecreatefromgif($logoPath);
                    break;
                default:
                    break;
            }
            
            if ($logoResource) {
                // Get logo dimensions
                $logoWidth = imagesx($logoResource);
                $logoHeight = imagesy($logoResource);
                
                // Calculate scaling to fit within max logo size while maintaining aspect ratio
                $scaleFactor = min($maxLogoSize / $logoWidth, $maxLogoSize / $logoHeight);
                $newLogoWidth = $logoWidth * $scaleFactor;
                $newLogoHeight = $logoHeight * $scaleFactor;
                
                // Create white background for logo (padding around logo)
                $white = imagecolorallocate($qrResource, 255, 255, 255);
                imagefilledrectangle(
                    $qrResource, 
                    $centerX - $newLogoWidth/2 - 5, 
                    $centerY - $newLogoHeight/2 - 5, 
                    $centerX + $newLogoWidth/2 + 5, 
                    $centerY + $newLogoHeight/2 + 5, 
                    $white
                );
                
                // Enable alpha blending for transparent logos
                imagealphablending($qrResource, true);
                imagesavealpha($qrResource, true);
                
                // Place logo in center
                imagecopyresampled(
                    $qrResource, 
                    $logoResource, 
                    $centerX - $newLogoWidth/2, 
                    $centerY - $newLogoHeight/2, 
                    0, 
                    0, 
                    $newLogoWidth, 
                    $newLogoHeight, 
                    $logoWidth, 
                    $logoHeight
                );
                
                imagedestroy($logoResource);
            }
        }
        
        // Convert to base64
        ob_start();
        imagepng($qrResource);
        $finalQRCode = ob_get_contents();
        ob_end_clean();
        
        imagedestroy($qrResource);
        
        return 'data:image/png;base64,' . base64_encode($finalQRCode);
    }
    
    public function generatePage() {
        $iosQR = $this->createQRCode($this->iosAppUrl, $this->appStoreLogo);
        $androidQR = $this->createQRCode($this->androidAppUrl, $this->playStoreLogo);
        
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <title>Infra Eye App QR Codes</title>
            <link rel="stylesheet" href="libraries/bootstrap/css/bootstrap.min.css">
            <style>
                body { padding: 20px; background-color: #f8f9fa; }
                .qr-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .qr-item { text-align: center; margin: 20px 0; }
                .qr-image { width: 250px; height: 250px; border: 2px solid #dee2e6; border-radius: 8px; }
                .app-info { margin-top: 15px; }
                .app-url { font-size: 12px; color: #6c757d; word-break: break-all; }
                .download-btn { margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="qr-container">
                    <h1 class="text-center mb-4">Infra Eye App - QR Codes</h1>
                    <p class="text-center text-muted mb-4">Scan the QR codes below to download the Infra Eye app</p>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="qr-item">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h4 class="mb-0">iOS App Store</h4>
                                    </div>
                                    <div class="card-body">
                                        <img src="' . $iosQR . '" class="qr-image" alt="iOS QR Code"/>
                                        <div class="app-info">
                                            <p class="app-url">' . $this->iosAppUrl . '</p>
                                            <p class="text-info"><small>Scan with your iPhone camera</small></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="qr-item">
                                <div class="card">
                                    <div class="card-header bg-success text-white">
                                        <h4 class="mb-0">Google Play Store</h4>
                                    </div>
                                    <div class="card-body">
                                        <img src="' . $androidQR . '" class="qr-image" alt="Android QR Code"/>
                                        <div class="app-info">
                                            <p class="app-url">' . $this->androidAppUrl . '</p>
                                            <p class="text-success"><small>Scan with your Android camera</small></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12 text-center">
                            <a href="?download=pdf" class="btn btn-primary btn-lg">
                               Download as PDF
                            </a>
                            <a href="index.php" class="btn btn-secondary btn-lg ml-2">
                                Back to CRM
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>';
    }
}

// Handle PDF download
if (isset($_GET['download']) && $_GET['download'] == 'pdf') {
    require_once "libraries/mpdf/mpdf/mpdf.php";
    
    $generator = new SimpleAppQRGenerator();
    $html = $generator->generatePage();
    
    $mpdf = new mPDF('c', 'A4', '', '', 15, 15, 15, 15, 15, 15);
    $mpdf->WriteHTML($html);
    $filename = 'InfraEye_QRCodes_' . date('Y-m-d_H-i-s') . '.pdf';
    $mpdf->Output($filename, 'D');
    exit();
}

// Display page
$generator = new SimpleAppQRGenerator();
echo $generator->generatePage();
?>