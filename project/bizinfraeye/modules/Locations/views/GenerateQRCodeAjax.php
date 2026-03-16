<?php
require 'phpqrcode/qrlib.php';
class Locations_GenerateQRCodeAjax_View extends Vtiger_BasicAjax_View {
	function __construct() {
		parent::__construct();
		$this->exposeMethod('GenerateQRCode');
		$this->exposeMethod('QrCodeButton');
	}

	function process(Vtiger_Request $request) {
		$mode = $request->get('mode');
		if(!empty($mode)) {
			$this->invokeExposedMethod($mode, $request);
			return;
		}
	}

	function ws_modulename($modulewsid) {
		$db = PearDatabase::getInstance();
		$result = $db->pquery("SELECT id FROM vtiger_ws_entity WHERE name=?", array($modulewsid));
		if ($db->num_rows($result)) return $db->query_result($result, 0, 'id');
		return false;
	}


	function createCustomQRCode($qrCodeData, $logoPath = null) {
		// Generate base QR code
		ob_start();
		QRcode::png($qrCodeData, null, QR_ECLEVEL_H, 10);
		$qrImage = ob_get_contents();
		ob_end_clean();
		
		$qrResource = imagecreatefromstring($qrImage);
		$width = imagesx($qrResource);
		$height = imagesy($qrResource);
		
		$centerX = $width / 2;
		$centerY = $height / 2;
		
		$maxLogoSize = $width / 4;
		
		if ($logoPath === null || !file_exists($logoPath)) {
			$logoPath = 'test/logo/logo_1(1).png'; 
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
				
				$white = imagecolorallocate($qrResource, 255, 255, 255);
				imagefilledrectangle(
					$qrResource, 
					$centerX - $newLogoWidth/2 - 2, 
					$centerY - $newLogoHeight/2 - 2, 
					$centerX + $newLogoWidth/2 + 2, 
					$centerY + $newLogoHeight/2 + 2, 
					$white
				);
				
				imagealphablending($qrResource, true);
				imagesavealpha($qrResource, true);
				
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
		
		ob_start();
		imagepng($qrResource);
		$finalQRCode = ob_get_contents();
		ob_end_clean();
		
		imagedestroy($qrResource);
		
		return 'data:image/png;base64,' . base64_encode($finalQRCode);
	}

	function QrCodeButton(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordIds = explode(',', $request->get('recordid')); 
		$logoPath = $request->get('logo_path', 'test/logo/logo_1(1).png'); 
		global $adb;
		$locationsData = array();
		
		foreach ($recordIds as $recordId) {

			$getLocationQuery = $adb->pquery('SELECT * FROM vtiger_locations 
				INNER JOIN vtiger_locationscf ON vtiger_locations.locationsid = vtiger_locationscf.locationsid
				WHERE vtiger_locations.locationsid = ?', array($recordId));
				
			if ($locationData = $adb->fetch_array($getLocationQuery)) {

				$locationInfo = array();
				foreach ($locationData as $key => $value) {
					if (!is_numeric($key)) { 
						$locationInfo[$key] = $value;
					}
				}
				
				$locationsData[] = $locationInfo;
			}
		}
		
		$locationsHtml = '
			<!DOCTYPE html>
			<html lang="en">
			<head>
				<meta charset="utf-8">
				<meta name="viewport" content="width=device-width, initial-scale=1">
				<style>
					table {
						font-family: arial, sans-serif;
						border-collapse: collapse;
						width: 100%;
					}
					td, th {
						border: 1px solid #dddddd;
						text-align: center;
						padding: 8px;
					}
					.qr-image {
						width: 150px;
						height: 150px;
					}
				</style>
			</head>
			<body>
			<div class="container mt-3">       
				<table class="table table-striped">
					<thead>
						<tr>
							<th>Location Name</th>
							<th>Coordinates</th>
							<th>QR Code</th>
						</tr>
					</thead>
					<tbody>';
	
		foreach ($locationsData as $location) {
			
			$qrCodeData = json_encode([
				'id' => $location['locationsid'],
				'name' => $location['block_name'],
				'latitude' => $location['latitude'],
				'longitude' => $location['longitude']
			]);
			
			$qrCodeBase64 = $this->createCustomQRCode($qrCodeData, $logoPath);
			
			$locationsHtml .= '<tr>
								<td>' . $location['block_name'] . '</td>
								<td>Lat: ' . $location['latitude'] . '<br>Long: ' . $location['longitude'] . '</td>
								<td><img class="qr-image" src="' . $qrCodeBase64 . '" alt="QR Code"/></td>
							</tr>';
		}
		
		$locationsHtml .= '
					</tbody>
				</table>
			</div>
			</body>
			</html>';
		
		ob_start();
		require_once "libraries/mpdf/mpdf/mpdf.php"; 
		$mpdf = new mPDF('c', 'A4', '', '', 15, 15, 15, 15, 15, 15);  
		$mpdf->WriteHTML($locationsHtml);
		$dateTime = new DateTime();
		$filename = 'Locations_' . $dateTime->format('Y-m-d_H:i:s') . '.pdf';
		$mpdf->Output($filename, 'D');
	}
	
}
?>