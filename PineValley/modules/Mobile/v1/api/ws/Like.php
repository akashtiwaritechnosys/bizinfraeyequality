<?php
// class Mobile_WS_LikePoll extends Mobile_WS_Controller
// {
//     // function requireLogin()
//     // {
//     //     return false;
//     // }

//     public function process(Mobile_API_Request $request)
//     {
//         global $adb, $current_user;
//         $pollId = $request->get('poll_id');
//         $userId = $current_user->id;

//         $pollQuery = "SELECT * FROM vtiger_poll WHERE pollid = ?";
//         $pollResult = $adb->pquery($pollQuery, array($pollId));
//         $uploadImagechk = $adb->query_result($pollResult, 0, 'poll_image_uploadchk');
//         $polltype = $adb->query_result($pollResult, 0, 'poll_type');
//         $uploadImage = $adb->query_result($pollResult, 0, 'poll_uploadpic');

//         if ($polltype == 'Normal') {
//             $checkbox = $request->get('checkbox');
//             // echo $checkbox;
//             // exit;
//         } else {
//             $imageId = $request->get('image_id');
//         }
//         $response = new Mobile_API_Response();

//         if (empty($pollId) || empty($userId)) {
//             $response->setResult('Poll ID or User ID is missing.');
//             return $response;
//         }

//         // Check if the user has already liked the poll
//         // $checkQuery = "SELECT id FROM vtiger_poll_likes WHERE poll_id = ? AND user_id = ?";
//         // $checkResult = $adb->pquery($checkQuery, array($pollId, $userId));

//         if ($polltype == 'Normal') {
//             $checkbox = $request->get('checkbox');
//             $checkQuery = "SELECT id FROM vtiger_poll_likes WHERE poll_id = ? AND user_id = ? AND checkbox = ?";
//             $checkResult = $adb->pquery($checkQuery, array($pollId, $userId, $checkbox));
//         } else {
//             $imageId = $request->get('image_id');
//             $checkQuery = "SELECT id FROM vtiger_poll_likes WHERE poll_id = ? AND user_id = ? AND image_id = ?";
//             $checkResult = $adb->pquery($checkQuery, array($pollId, $userId, $imageId));
//         }


//         if ($adb->num_rows($checkResult) > 0) {
//             $response->setResult('You have already liked this poll.');
//             return $response;
//         } else {
//             // if (empty($uploadImage) && ($polltype == 'Normal') && (empty($uploadImagechk))) {
//             if (empty($uploadImage) && ($polltype == 'Normal')) {

//                 if ($uploadImagechk == 1 && $uploadImagechk == $checkbox) {
//                     $adb->pquery(
//                         "INSERT INTO vtiger_poll_images (poll_id, image_name, like_count) VALUES (?, ?, 1)",
//                         array($pollId, $checkbox)
//                     );
//                 } else {
//                     $adb->pquery(
//                         "INSERT INTO vtiger_poll_images (poll_id, image_name, like_count) VALUES (?, ?, 1)",
//                         array($pollId, $checkbox)
//                     );
//                 }


//                 // Insert into likes table
//                 // $adb->pquery(
//                 //     "INSERT INTO vtiger_poll_likes (poll_id, user_id) VALUES (?, ?)",
//                 //     array($pollId, $userId)
//                 // );
//                 $adb->pquery(
//                     "INSERT INTO vtiger_poll_likes (poll_id, user_id, checkbox) VALUES (?, ?, ?)",
//                     array($pollId, $userId, $checkbox)
//                 );


//                 // Always fetch like count for every image
//                 $likeImages[] = array(
//                     'check_count' => $this->getLikeCountForcheckbox($pollId),
//                     'unchecked_count' => $this->getLikeCountForuncheckcheckbox($pollId)
//                 );

//                 // Update main poll like count
//                 $adb->pquery("UPDATE vtiger_poll SET like_count = like_count + 1 WHERE pollid = ?", array($pollId));
//                 if ($checkbox == 1) {
//                     $adb->pquery("UPDATE vtiger_poll SET poll_image_countchk = poll_image_countchk + 1 WHERE pollid = ?", array($pollId));
//                 } else {
//                     $adb->pquery("UPDATE vtiger_poll SET poll_image_countunchk = poll_image_countunchk + 1 WHERE pollid = ?", array($pollId));
//                 }

//                 $response->setApiSucessMessage('Poll liked successfully.');
//                 $response->setResult(array(
//                     'total_like_count' => $this->getLikeCount($pollId),
//                     'image_likes' => $likeImages
//                 ));
//                 return $response;
//             } else {

//                 //$imageNames = array_filter(explode(',', $uploadImage));

//                 $likeImages = [];

//                 //foreach ($imageNames as $imageName) {
//                 // Get corresponding attachment
//                 $attachmentQuery = "SELECT a.attachmentsid,a.name FROM vtiger_attachments a 
//                                         INNER JOIN vtiger_seattachmentsrel sa ON a.attachmentsid = sa.attachmentsid 
//                                         WHERE sa.crmid = ?";
//                 $attachmentResult = $adb->pquery($attachmentQuery, array($pollId));

//                 $rowCount = $adb->num_rows($attachmentResult);
//                 if ($rowCount > 0) {
//                     for ($i = 0; $i < $rowCount; $i++) {
//                         $attachmentId = $adb->query_result($attachmentResult, $i, 'attachmentsid');
//                         $attachmentname = $adb->query_result($attachmentResult, $i, 'name');

//                         // If this is the liked image, insert like
//                         if ($imageId == $attachmentId) {
//                             // Insert like in poll images table
//                             $adb->pquery(
//                                 "INSERT INTO vtiger_poll_images (poll_id, attachment_id, image_name, like_count) VALUES (?, ?, ?, 1)",
//                                 array($pollId, $attachmentId, $attachmentname)
//                             );

//                             // Insert into likes table
//                             $adb->pquery(
//                                 "INSERT INTO vtiger_poll_likes (poll_id, user_id, image_id) VALUES (?, ?, ?)",
//                                 array($pollId, $userId, $attachmentId)
//                             );
//                         }

//                         // Always fetch like count for every image
//                         $likeImages[] = array(
//                             'image_name' => $attachmentname,
//                             'attachment_id' => $attachmentId,
//                             'like_count' => $this->getLikeCountForImage($pollId, $attachmentId)
//                         );
//                     }
//                 }
//                 //}

//                 // Update main poll like count
//                 $adb->pquery("UPDATE vtiger_poll SET like_count = like_count + 1 WHERE pollid = ?", array($pollId));

//                 $response->setApiSucessMessage('Poll liked successfully.');
//                 $response->setResult(array(
//                     'total_like_count' => $this->getLikeCount($pollId),
//                     'image_likes' => $likeImages
//                 ));

//                 return $response;
//             }
//         }
//     }

//     private function getLikeCount($pollId)
//     {
//         global $adb;

//         $query = "SELECT like_count FROM vtiger_poll WHERE pollid = ?";
//         $result = $adb->pquery($query, array($pollId));

//         return $adb->query_result($result, 0, 'like_count');
//     }

//     private function getLikeCountForImage($pollId, $attachmentId)
//     {
//         global $adb;

//         $query = "SELECT COUNT(*) AS like_count FROM vtiger_poll_images WHERE poll_id = ? AND attachment_id = ?";
//         $result = $adb->pquery($query, array($pollId, $attachmentId));

//         return $adb->query_result($result, 0, 'like_count');
//     }

//     private function getLikeCountForcheckbox($pollId)
//     {
//         global $adb;

//         $query = "SELECT COUNT(*) AS like_count FROM vtiger_poll_images WHERE poll_id = ? AND image_name = ?";
//         $result = $adb->pquery($query, array($pollId, 1));

//         return $adb->query_result($result, 0, 'like_count');
//     }

//     private function getLikeCountForuncheckcheckbox($pollId)
//     {
//         global $adb;

//         $query = "SELECT COUNT(*) AS like_count FROM vtiger_poll_images WHERE poll_id = ? AND image_name = ?";
//         $result = $adb->pquery($query, array($pollId, 0));

//         return $adb->query_result($result, 0, 'like_count');
//     }
// }

class Mobile_WS_LikePoll extends Mobile_WS_Controller
{
    // function requireLogin()
    // {
    //     return false;
    // }

    public function process(Mobile_API_Request $request)
    {
        global $adb, $current_user;
        $pollId = $request->get('poll_id');
        $userId = $current_user->id;

        $pollQuery = "SELECT * FROM vtiger_poll WHERE pollid = ?";
        $pollResult = $adb->pquery($pollQuery, array($pollId));
        $uploadImagechk = $adb->query_result($pollResult, 0, 'poll_image_uploadchk');
        $polltype = $adb->query_result($pollResult, 0, 'poll_type');
        $uploadImage = $adb->query_result($pollResult, 0, 'poll_uploadpic');

        if ($polltype == 'Normal') {
            $checkbox = $request->get('checkbox');
        } else {
            $imageId = $request->get('image_id');
        }
        $response = new Mobile_API_Response();

        if (empty($pollId) || empty($userId)) {
            $response->setResult('Poll ID or User ID is missing.');
            return $response;
        }

        // Check if the current user has already liked the poll
        if ($polltype == 'Normal') {
            $checkbox = $request->get('checkbox');
            $checkQuery = "SELECT id FROM vtiger_poll_likes WHERE poll_id = ? AND user_id = ? AND checkbox = ?";
            $checkResult = $adb->pquery($checkQuery, array($pollId, $userId, $checkbox));
        } else {
            $imageId = $request->get('image_id');
            $checkQuery = "SELECT id FROM vtiger_poll_likes WHERE poll_id = ? AND user_id = ? AND image_id = ?";
            $checkResult = $adb->pquery($checkQuery, array($pollId, $userId, $imageId));
        }

        if ($adb->num_rows($checkResult) > 0) {
            $response->setResult('You have already liked this poll.');
            return $response;
        } else {
            if (empty($uploadImage) && ($polltype == 'Normal')) {
                // For Normal poll type
                if ($uploadImagechk == 1 && $uploadImagechk == $checkbox) {
                    // Check if an entry already exists for this poll and checkbox value
                    $checkImageQuery = "SELECT COUNT(*) as count FROM vtiger_poll_images WHERE poll_id = ? AND image_name = ?";
                    $checkImageResult = $adb->pquery($checkImageQuery, array($pollId, $checkbox));
                    $imageExists = $adb->query_result($checkImageResult, 0, 'count');
                    
                    if ($imageExists > 0) {
                        // Update existing image count
                        $adb->pquery(
                            "UPDATE vtiger_poll_images SET like_count = like_count + 1 WHERE poll_id = ? AND image_name = ?",
                            array($pollId, $checkbox)
                        );
                    } else {
                        // Insert new image record
                        $adb->pquery(
                            "INSERT INTO vtiger_poll_images (poll_id, image_name, like_count) VALUES (?, ?, 1)",
                            array($pollId, $checkbox)
                        );
                    }
                } else {
                    // Check if an entry already exists for this poll and checkbox value
                    $checkImageQuery = "SELECT COUNT(*) as count FROM vtiger_poll_images WHERE poll_id = ? AND image_name = ?";
                    $checkImageResult = $adb->pquery($checkImageQuery, array($pollId, $checkbox));
                    $imageExists = $adb->query_result($checkImageResult, 0, 'count');
                    
                    if ($imageExists > 0) {
                        // Update existing image count
                        $adb->pquery(
                            "UPDATE vtiger_poll_images SET like_count = like_count + 1 WHERE poll_id = ? AND image_name = ?",
                            array($pollId, $checkbox)
                        );
                    } else {
                        // Insert new image record
                        $adb->pquery(
                            "INSERT INTO vtiger_poll_images (poll_id, image_name, like_count) VALUES (?, ?, 1)",
                            array($pollId, $checkbox)
                        );
                    }
                }

                // Insert into likes table - this records the user's specific choice
                $adb->pquery(
                    "INSERT INTO vtiger_poll_likes (poll_id, user_id, checkbox) VALUES (?, ?, ?)",
                    array($pollId, $userId, $checkbox)
                );

                // Always fetch like count for every image
                $likeImages[] = array(
                    'check_count' => $this->getLikeCountForcheckbox($pollId),
                    'unchecked_count' => $this->getLikeCountForuncheckcheckbox($pollId)
                );

                // Update main poll like count
                $adb->pquery("UPDATE vtiger_poll SET like_count = like_count + 1 WHERE pollid = ?", array($pollId));
                if ($checkbox == 1) {
                    $adb->pquery("UPDATE vtiger_poll SET poll_image_countchk = poll_image_countchk + 1 WHERE pollid = ?", array($pollId));
                } else {
                    $adb->pquery("UPDATE vtiger_poll SET poll_image_countunchk = poll_image_countunchk + 1 WHERE pollid = ?", array($pollId));
                }

                $response->setApiSucessMessage('Poll liked successfully.');
                $response->setResult(array(
                    'total_like_count' => $this->getLikeCount($pollId),
                    'image_likes' => $likeImages,
                    'user_liked' => true,
                    'user_choice' => $checkbox
                ));
                return $response;
            } else {
                // For polls with images
                $likeImages = [];

                // Get corresponding attachment
                $attachmentQuery = "SELECT a.attachmentsid,a.name FROM vtiger_attachments a 
                                    INNER JOIN vtiger_seattachmentsrel sa ON a.attachmentsid = sa.attachmentsid 
                                    WHERE sa.crmid = ?";
                $attachmentResult = $adb->pquery($attachmentQuery, array($pollId));

                $rowCount = $adb->num_rows($attachmentResult);
                if ($rowCount > 0) {
                    for ($i = 0; $i < $rowCount; $i++) {
                        $attachmentId = $adb->query_result($attachmentResult, $i, 'attachmentsid');
                        $attachmentname = $adb->query_result($attachmentResult, $i, 'name');

                        // If this is the liked image, insert like
                        if ($imageId == $attachmentId) {
                            // Check if an entry already exists for this poll and image
                            $checkImageQuery = "SELECT COUNT(*) as count FROM vtiger_poll_images WHERE poll_id = ? AND attachment_id = ?";
                            $checkImageResult = $adb->pquery($checkImageQuery, array($pollId, $attachmentId));
                            $imageExists = $adb->query_result($checkImageResult, 0, 'count');
                            
                            if ($imageExists > 0) {
                                // Update existing image count
                                $adb->pquery(
                                    "UPDATE vtiger_poll_images SET like_count = like_count + 1 WHERE poll_id = ? AND attachment_id = ?",
                                    array($pollId, $attachmentId)
                                );
                            } else {
                                // Insert like in poll images table
                                $adb->pquery(
                                    "INSERT INTO vtiger_poll_images (poll_id, attachment_id, image_name, like_count) VALUES (?, ?, ?, 1)",
                                    array($pollId, $attachmentId, $attachmentname)
                                );
                            }

                            // Insert into likes table
                            $adb->pquery(
                                "INSERT INTO vtiger_poll_likes (poll_id, user_id, image_id) VALUES (?, ?, ?)",
                                array($pollId, $userId, $attachmentId)
                            );
                        }

                        // Always fetch like count for every image
                        $likeImages[] = array(
                            'image_name' => $attachmentname,
                            'attachment_id' => $attachmentId,
                            'like_count' => $this->getLikeCountForImage($pollId, $attachmentId)
                        );
                    }
                }

                // Update main poll like count
                $adb->pquery("UPDATE vtiger_poll SET like_count = like_count + 1 WHERE pollid = ?", array($pollId));

                $response->setApiSucessMessage('Poll liked successfully.');
                $response->setResult(array(
                    'total_like_count' => $this->getLikeCount($pollId),
                    'image_likes' => $likeImages,
                    'user_liked' => true,
                    'user_choice' => $imageId
                ));

                return $response;
            }
        }
    }

    private function getLikeCount($pollId)
    {
        global $adb;

        $query = "SELECT like_count FROM vtiger_poll WHERE pollid = ?";
        $result = $adb->pquery($query, array($pollId));

        return $adb->query_result($result, 0, 'like_count');
    }

    private function getLikeCountForImage($pollId, $attachmentId)
    {
        global $adb;

        $query = "SELECT COUNT(*) AS like_count FROM vtiger_poll_likes WHERE poll_id = ? AND image_id = ?";
        $result = $adb->pquery($query, array($pollId, $attachmentId));

        return $adb->query_result($result, 0, 'like_count');
    }

    private function getLikeCountForcheckbox($pollId)
    {
        global $adb;

        $query = "SELECT COUNT(*) AS like_count FROM vtiger_poll_likes WHERE poll_id = ? AND checkbox = ?";
        $result = $adb->pquery($query, array($pollId, 1));

        return $adb->query_result($result, 0, 'like_count');
    }

    private function getLikeCountForuncheckcheckbox($pollId)
    {
        global $adb;

        $query = "SELECT COUNT(*) AS like_count FROM vtiger_poll_likes WHERE poll_id = ? AND checkbox = ?";
        $result = $adb->pquery($query, array($pollId, 0));

        return $adb->query_result($result, 0, 'like_count');
    }
    
    public function hasUserLikedPoll($pollId, $userId)
    {
        global $adb;
        
        $query = "SELECT id FROM vtiger_poll_likes WHERE poll_id = ? AND user_id = ?";
        $result = $adb->pquery($query, array($pollId, $userId));
        
        return $adb->num_rows($result) > 0;
    }
    
    public function getUserPollChoice($pollId, $userId)
    {
        global $adb;
        
        $query = "SELECT checkbox, image_id FROM vtiger_poll_likes WHERE poll_id = ? AND user_id = ?";
        $result = $adb->pquery($query, array($pollId, $userId));
        
        if ($adb->num_rows($result) > 0) {
            $checkbox = $adb->query_result($result, 0, 'checkbox');
            $imageId = $adb->query_result($result, 0, 'image_id');
            
            return array(
                'checkbox' => $checkbox,
                'image_id' => $imageId
            );
        }
        
        return null;
    }
}