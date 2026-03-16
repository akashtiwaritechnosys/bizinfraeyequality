<?php
// header('Content-Type: application/json');
// header('Access-Control-Allow-Origin: *');
// header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
// header('Access-Control-Allow-Headers: Content-Type, Authorization');

// // Mobile Ad API Bridge for vTiger + Revive AdServer
// class MobileAdAPI {
//     private $vtigerUrl;
//     private $adserverPath;
//     private $sessionId;
    
//     public function __construct() {
//         $this->vtigerUrl = 'http://api.bizinfratech.in/bizinfraeyequality/VintageVilla';
//         $this->adserverPath = '/data/html/adserver';
//     }
    
//     public function getAds($zoneId = null, $userId = null) {
//         // Implementation for fetching ads
//         return [
//             'success' => true,
//             'ads' => [],
//             'message' => 'API endpoint ready for mobile integration'
//         ];
//     }
    
//     public function trackImpression($adId, $userId) {
//         // Implementation for tracking impressions
//         return ['success' => true, 'tracked' => true];
//     }
    
//     public function trackClick($adId, $userId) {
//         // Implementation for tracking clicks
//         return ['success' => true, 'tracked' => true];
//     }
// }

// // Handle API requests
// $api = new MobileAdAPI();
// $method = $_SERVER['REQUEST_METHOD'];
// $action = $_GET['action'] ?? '';

// switch ($action) {
//     case 'getAds':
//         echo json_encode($api->getAds($_GET['zone'] ?? null, $_GET['user'] ?? null));
//         break;
//     case 'trackImpression':
//         echo json_encode($api->trackImpression($_POST['adId'] ?? '', $_POST['userId'] ?? ''));
//         break;
//     case 'trackClick':
//         echo json_encode($api->trackClick($_POST['adId'] ?? '', $_POST['userId'] ?? ''));
//         break;
//     default:
//         echo json_encode(['success' => false, 'message' => 'Invalid action']);
// }


header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Mobile Ad API Bridge for Revive AdServer
class ReviveMobileAPI {
    private $reviveUrl;
    private $revivePath;
    private $dbHost;
    private $dbName;
    private $dbUser;
    private $dbPass;
    private $pdo;
    
    public function __construct() {
        // Update these paths according to your setup
        $this->reviveUrl = 'http://api.bizinfratech.in/bizinfraeyequality/VintageVilla';
        $this->revivePath = '/data/html/adserver';
        
        // Database configuration (update with your Revive DB credentials)
        $this->dbHost = 'localhost';
        $this->dbName = 'revive_adserver'; // Your Revive database name
        $this->dbUser = 'adserver_user';
        $this->dbPass = 'Revive@123';
        
        $this->initDatabase();
    }
    
    private function initDatabase() {
        try {
            $this->pdo = new PDO(
                "mysql:host={$this->dbHost};dbname={$this->dbName};charset=utf8",
                $this->dbUser,
                $this->dbPass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
        }
    }
    
    public function getAdvertisers() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    c.clientid,
                    c.clientname,
                    c.contact,
                    c.email,
                    c.updated,
                    c.type,
                    COUNT(b.bannerid) as banner_count
                FROM rv_clients c
               LEFT JOIN rv_campaigns ca ON c.clientid = ca.clientid
               LEFT JOIN rv_banners b ON ca.campaignid = b.campaignid
                WHERE c.type = 0
                GROUP BY c.clientid
                ORDER BY c.updated DESC
            ");
            $stmt->execute();
            $advertisers = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            return [
                'success' => true,
                'count' => count($advertisers),
                'advertisers' => $advertisers
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ];
        }
    }
    
    public function getBanners($advertiserId = null, $zoneId = null) {
    try {
        $whereClause = "WHERE b.status = 0"; // Active banners only
        $params = [];

        if ($advertiserId) {
            $whereClause .= " AND c.clientid = :advertiser_id";
            $params['advertiser_id'] = $advertiserId;
        }

        if ($zoneId) {
            $whereClause .= " AND EXISTS (
                SELECT 1 
                FROM rv_ad_zone_assoc az 
                WHERE az.ad_id = b.bannerid AND az.zone_id = :zone_id
            )";
            $params['zone_id'] = $zoneId;
        }

        $stmt = $this->pdo->prepare("
            SELECT 
                b.bannerid,
                b.campaignid,
                c.clientid,
                b.description AS banner_name,
                b.width,
                b.height,
                b.imageurl,
                b.htmltemplate,
                b.url AS click_url,
                b.target,
                b.alt,
                b.filename,
                b.contenttype,
                c.clientname AS advertiser_name,
                ca.campaignname,
                b.updated,
                b.weight,
                (
                    SELECT GROUP_CONCAT(z.zonename)
                    FROM rv_ad_zone_assoc az
                    LEFT JOIN rv_zones z ON az.zone_id = z.zoneid
                    WHERE az.ad_id = b.bannerid
                ) AS zones
            FROM rv_banners b
            LEFT JOIN rv_campaigns ca ON b.campaignid = ca.campaignid
            LEFT JOIN rv_clients c ON ca.clientid = c.clientid
            $whereClause
            ORDER BY b.updated DESC
        ");

        $stmt->execute($params);
        $banners = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($banners as &$banner) {
            if ($banner['filename']) {
                $banner['image_full_url'] = $this->reviveUrl . '/www/images/' . $banner['filename'];
            }
            $banner['banner_type'] = $this->detectBannerType($banner);
        }

        return [
            'success' => true,
            'count' => count($banners),
            'banners' => $banners
        ];
    } catch (PDOException $e) {
        return [
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ];
    }
}

    
    public function getZones() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    z.zoneid,
                    z.zonename,
                    z.description,
                    z.width,
                    z.height,
                    z.zonetype,
                    a.affiliatename as website_name,
                    COUNT(az.ad_id) as banner_count
                FROM rv_zones z
                LEFT JOIN rv_affiliates a ON z.affiliateid = a.affiliateid
                LEFT JOIN rv_ad_zone_assoc az ON z.zoneid = az.zoneid
                GROUP BY z.zoneid
                ORDER BY z.zonename
            ");
            $stmt->execute();
            $zones = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            return [
                'success' => true,
                'count' => count($zones),
                'zones' => $zones
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ];
        }
    }
    
    public function getAdForZone($zoneId, $userId = null) {
        try {
            // Get zone information
            $zoneStmt = $this->pdo->prepare("
                SELECT * FROM rv_zones WHERE zoneid = :zone_id
            ");
            $zoneStmt->execute(['zone_id' => $zoneId]);
            $zone = $zoneStmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$zone) {
                return ['success' => false, 'message' => 'Zone not found'];
            }
            
            // Get random active banner for this zone
            $bannerStmt = $this->pdo->prepare("
                SELECT 
                    b.*,
                    c.clientname as advertiser_name,
                    ca.campaignname
                FROM rv_banners b
                JOIN rv_ad_zone_assoc az ON b.bannerid = az.ad_id
                JOIN rv_clients c ON b.clientid = c.clientid
                JOIN rv_campaigns ca ON b.campaignid = ca.campaignid
                WHERE az.zoneid = :zone_id 
                AND b.status = 0
                AND ca.status = 0
                AND c.type = 0
                ORDER BY RAND()
                LIMIT 1
            ");
            $bannerStmt->execute(['zone_id' => $zoneId]);
            $banner = $bannerStmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$banner) {
                return ['success' => false, 'message' => 'No active banners for this zone'];
            }
            
            // Add full image URL
            if ($banner['filename']) {
                $banner['image_full_url'] = $this->reviveUrl . '/www/images/' . $banner['filename'];
            }
            
            $banner['banner_type'] = $this->detectBannerType($banner);
            $banner['zone_info'] = $zone;
            
            return [
                'success' => true,
                'ad' => $banner
            ];
            
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ];
        }
    }
    
    public function trackImpression($bannerId, $zoneId = null, $userId = null) {
        try {
            // Log impression in Revive's data_summary_ad_hourly table
            $stmt = $this->pdo->prepare("
                INSERT INTO rv_data_summary_ad_hourly 
                (date_time, ad_id, creative_id, zone_id, requests, impressions, clicks, conversions, updated)
                VALUES (DATE_FORMAT(NOW(), '%Y-%m-%d %H:00:00'), :banner_id, :banner_id, :zone_id, 1, 1, 0, 0, NOW())
                ON DUPLICATE KEY UPDATE 
                requests = requests + 1,
                impressions = impressions + 1,
                updated = NOW()
            ");
            
            $stmt->execute([
                'banner_id' => $bannerId,
                'zone_id' => $zoneId ?: 0
            ]);
            
            return [
                'success' => true,
                'message' => 'Impression tracked successfully'
            ];
            
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Failed to track impression: ' . $e->getMessage()
            ];
        }
    }
    
    public function trackClick($bannerId, $zoneId = null, $userId = null) {
        try {
            // Log click in Revive's data_summary_ad_hourly table
            $stmt = $this->pdo->prepare("
                INSERT INTO rv_data_summary_ad_hourly 
                (date_time, ad_id, creative_id, zone_id, requests, impressions, clicks, conversions, updated)
                VALUES (DATE_FORMAT(NOW(), '%Y-%m-%d %H:00:00'), :banner_id, :banner_id, :zone_id, 0, 0, 1, 0, NOW())
                ON DUPLICATE KEY UPDATE 
                clicks = clicks + 1,
                updated = NOW()
            ");
            
            $stmt->execute([
                'banner_id' => $bannerId,
                'zone_id' => $zoneId ?: 0
            ]);
            
            // Get the click URL
            $urlStmt = $this->pdo->prepare("SELECT url FROM rv_banners WHERE bannerid = :banner_id");
            $urlStmt->execute(['banner_id' => $bannerId]);
            $banner = $urlStmt->fetch(PDO::FETCH_ASSOC);
            
            return [
                'success' => true,
                'message' => 'Click tracked successfully',
                'redirect_url' => $banner['url'] ?? '#'
            ];
            
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Failed to track click: ' . $e->getMessage()
            ];
        }
    }
    
    private function detectBannerType($banner) {
        if (!empty($banner['htmltemplate'])) {
            return 'html';
        } elseif (!empty($banner['filename'])) {
            $ext = strtolower(pathinfo($banner['filename'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                return 'image';
            } elseif ($ext === 'swf') {
                return 'flash';
            }
        }
        return 'text';
    }
    
    public function getStats($advertiserId = null, $days = 7) {
        try {
            $whereClause = "WHERE h.date_time >= DATE_SUB(NOW(), INTERVAL :days DAY)";
            $params = ['days' => $days];
            
            if ($advertiserId) {
                $whereClause .= " AND b.clientid = :advertiser_id";
                $params['advertiser_id'] = $advertiserId;
            }
            
            $stmt = $this->pdo->prepare("
                SELECT 
                    DATE(h.date_time) as date,
                    SUM(h.requests) as total_requests,
                    SUM(h.impressions) as total_impressions,
                    SUM(h.clicks) as total_clicks,
                    ROUND(AVG(CASE WHEN h.impressions > 0 THEN (h.clicks / h.impressions) * 100 ELSE 0 END), 2) as avg_ctr
                FROM rv_data_summary_ad_hourly h
                LEFT JOIN rv_banners b ON h.ad_id = b.bannerid
                {$whereClause}
                GROUP BY DATE(h.date_time)
                ORDER BY date DESC
            ");
            
            $stmt->execute($params);
            $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            return [
                'success' => true,
                'stats' => $stats
            ];
            
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ];
        }
    }
}

// Handle API requests
try {
    $api = new ReviveMobileAPI();
    $method = $_SERVER['REQUEST_METHOD'];
    $action = $_GET['action'] ?? '';
    
    switch ($action) {
        case 'getAdvertisers':
            echo json_encode($api->getAdvertisers());
            break;
            
        case 'getBanners':
            $advertiserId = $_GET['advertiser_id'] ?? null;
            $zoneId = $_GET['zone_id'] ?? null;
            echo json_encode($api->getBanners($advertiserId, $zoneId));
            break;
            
        case 'getZones':
            echo json_encode($api->getZones());
            break;
            
        case 'getAd':
            $zoneId = $_GET['zone_id'] ?? null;
            $userId = $_GET['user_id'] ?? null;
            if (!$zoneId) {
                echo json_encode(['success' => false, 'message' => 'Zone ID required']);
                break;
            }
            echo json_encode($api->getAdForZone($zoneId, $userId));
            break;
            
        case 'trackImpression':
            $bannerId = $_POST['banner_id'] ?? $_GET['banner_id'] ?? null;
            $zoneId = $_POST['zone_id'] ?? $_GET['zone_id'] ?? null;
            $userId = $_POST['user_id'] ?? $_GET['user_id'] ?? null;
            if (!$bannerId) {
                echo json_encode(['success' => false, 'message' => 'Banner ID required']);
                break;
            }
            echo json_encode($api->trackImpression($bannerId, $zoneId, $userId));
            break;
            
        case 'trackClick':
            $bannerId = $_POST['banner_id'] ?? $_GET['banner_id'] ?? null;
            $zoneId = $_POST['zone_id'] ?? $_GET['zone_id'] ?? null;
            $userId = $_POST['user_id'] ?? $_GET['user_id'] ?? null;
            if (!$bannerId) {
                echo json_encode(['success' => false, 'message' => 'Banner ID required']);
                break;
            }
            echo json_encode($api->trackClick($bannerId, $zoneId, $userId));
            break;
            
        case 'getStats':
            $advertiserId = $_GET['advertiser_id'] ?? null;
            $days = $_GET['days'] ?? 7;
            echo json_encode($api->getStats($advertiserId, $days));
            break;
            
        case 'test':
            echo json_encode([
                'success' => true,
                'message' => 'Revive Mobile API is working',
                'timestamp' => date('Y-m-d H:i:s'),
                'available_actions' => [
                    'getAdvertisers',
                    'getBanners',
                    'getZones', 
                    'getAd',
                    'trackImpression',
                    'trackClick',
                    'getStats'
                ]
            ]);
            break;
            
        default:
            echo json_encode([
                'success' => false, 
                'message' => 'Invalid action. Available actions: getAdvertisers, getBanners, getZones, getAd, trackImpression, trackClick, getStats, test'
            ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'API Error: ' . $e->getMessage()
    ]);
}

?>
