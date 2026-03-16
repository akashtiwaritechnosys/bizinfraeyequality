<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
class Mobile_WS_LikePoll extends Mobile_WS_Controller {
    function requireLogin() {
        return false;  
    }
    public function process(Mobile_API_Request $request) {
        global $adb;

        $pollId = $request->get('poll_id'); // Poll ID
        $userId = $request->get('user_id'); // User ID (sent by the mobile app)

        if (empty($pollId) || empty($userId)) {
            $response = new Mobile_API_Response();
            $response->setResult('Poll ID or User ID is missing.');
            return $response;
        }

        // Check if the user has already liked this poll
        $checkQuery = "SELECT id FROM vtiger_poll_likes WHERE poll_id = ? AND user_id = ?";
        $checkResult = $adb->pquery($checkQuery, array($pollId, $userId));

        if ($adb->num_rows($checkResult) > 0) {
            // User has already liked the poll
            $response = new Mobile_API_Response();
            $response->setResult('You have already liked this poll.');
        } else {
            // Insert like record
            $insertQuery = "INSERT INTO vtiger_poll_likes (poll_id, user_id) VALUES (?, ?)";
            $adb->pquery($insertQuery, array($pollId, $userId));

            // Update like count for the poll
            $updateQuery = "UPDATE vtiger_poll SET like_count = like_count + 1 WHERE pollid = ?";
            $adb->pquery($updateQuery, array($pollId));

            // Return success response
            $response = new Mobile_API_Response();
            $response->setApiSucessMessage('Poll liked successfully.');
            $response->setResult(array('like_count' => $this->getLikeCount($pollId)));
        }

        return $response;
    }

    // Function to fetch the updated like count after liking
    private function getLikeCount($pollId) {
        global $adb;
        
        $query = "SELECT like_count FROM vtiger_poll WHERE pollid = ?";
        $result = $adb->pquery($query, array($pollId));
        
        return $adb->query_result($result, 0, 'like_count');
    }
}