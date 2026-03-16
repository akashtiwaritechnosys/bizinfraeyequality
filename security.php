<?php
class SecurityValidator {
    
    private $allowedIPs = ['216.48.190.195'];

    public function validateRequest() {
        $this->validateIPAddress();
        $this->verifyAccessToken();
    }

    private function validateIPAddress() {
        $clientIP = $this->getClientIP();
        
        if (!in_array($clientIP, $this->allowedIPs)) {
            http_response_code(403);
            die(json_encode([
                'error' => 'Access Denied',
                'message' => 'Your IP address is not authorized',
                'client_ip' => $clientIP
            ]));
        }
    }

    private function getClientIP() {
        $ipAddresses = [
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        ];

        foreach ($ipAddresses as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = trim($_SERVER[$key]);
                
                // Handle multiple IPs in X-Forwarded-For header
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                
                return $ip;
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? '216.48.190.195';
    }

    private function verifyAccessToken() {
        $headers = getallheaders();
        $providedToken = isset($headers['Authorization']) ? 
            str_replace('Bearer ', '', $headers['Authorization']) : 
            null;
       
        if (!$providedToken) {
            http_response_code(401);
            die(json_encode(['error' => 'No access token provided']));
        }
       
        $tokenFile = __DIR__ . '/token.key';
        if (!file_exists($tokenFile)) {
            http_response_code(403);
            die(json_encode(['error' => 'Token file not found']));
        }
       
        $validToken = file_get_contents($tokenFile);
       
        if ($providedToken !== trim($validToken)) {
            http_response_code(403);
            die(json_encode([
                'error' => 'Invalid access token',
                'client_ip' => $this->getClientIP()
            ]));
        }
       
        return true;
    }

}



