<?php
include_once 'include/Webservices/Retrieve.php';

class Mobile_WS_AddToFlat extends Mobile_WS_Controller {

    public function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        global $adb, $current_user;

        try {
            $helperId = $request->get('helper_id');
            $bookingTimeslot = $request->get('booking_timeslot'); 
            
            if (!$helperId) {
                throw new Exception('Helper ID is required');
            }
            
            if (!$bookingTimeslot) {
                throw new Exception('Booking timeslot is required');
            }

            // Step 1: Fetch the username of the logged-in user
            $userName = $current_user->user_name;

            // Step 2: Fetch related block and society from vtiger_owner using badge_no
            $ownerQuery = "SELECT related_block, related_flat, ownerid 
                          FROM vtiger_owner 
                          WHERE badge_no = ?";
            $ownerResult = $adb->pquery($ownerQuery, [$userName]);
            if (!$ownerResult || $adb->num_rows($ownerResult) === 0) {
                throw new Exception('Owner details not found');
            }
            $blockId = $adb->query_result($ownerResult, 0, 'related_block');
            $societyId = $adb->query_result($ownerResult, 0, 'related_flat');
            $ownerId = $adb->query_result($ownerResult, 0, 'ownerid');

            // Step 3: Verify helper record exists
            $helperQuery = "SELECT domestichelpid 
                           FROM vtiger_domestichelp 
                           WHERE domestichelpid = ?";
            $helperResult = $adb->pquery($helperQuery, [$helperId]);
            if (!$helperResult || $adb->num_rows($helperResult) === 0) {
                throw new Exception('Helper record not found');
            }

            // Step 4: Check if the selected timeslot is already booked by this owner with this helper
            $timeslotConflictQuery = "SELECT id, booking_timeslot FROM vtiger_helper_flat_relation 
                                    WHERE helper_id = ? AND owner_id = ? AND status = 1";
            $conflictResult = $adb->pquery($timeslotConflictQuery, [$helperId, $ownerId]);
            
            if ($conflictResult && $adb->num_rows($conflictResult) > 0) {
                $existingTimeslots = $adb->query_result($conflictResult, 0, 'booking_timeslot');
                
                // Check if the specific timeslot is already booked
                $existingSlots = [];
                if (strpos($existingTimeslots, '|##|') !== false) {
                    $existingSlots = explode('|##|', $existingTimeslots);
                } else if (strpos($existingTimeslots, ',') !== false) {
                    $existingSlots = explode(',', $existingTimeslots);
                } else {
                    $existingSlots = [$existingTimeslots];
                }
                
                $existingSlots = array_map('trim', $existingSlots);
                
                if (in_array(trim($bookingTimeslot), $existingSlots)) {
                    throw new Exception('You have already booked this timeslot with this helper');
                }
            }

            // Step 5: Check if owner already has a booking for this timeslot with any helper
            // $ownerTimeslotQuery = "SELECT hfr.id, dh.domhelp_name 
            //                      FROM vtiger_helper_flat_relation hfr
            //                      JOIN vtiger_domestichelp dh ON hfr.helper_id = dh.domestichelpid
            //                      WHERE hfr.owner_id = ? AND hfr.booking_timeslot = ? AND hfr.status = 1";
            // $ownerTimeslotResult = $adb->pquery($ownerTimeslotQuery, [$ownerId, $bookingTimeslot]);
            
            // if ($ownerTimeslotResult && $adb->num_rows($ownerTimeslotResult) > 0) {
            //     $existingHelperName = $adb->query_result($ownerTimeslotResult, 0, 'domhelp_name');
            //     throw new Exception("You already have a booking for this timeslot with helper: $existingHelperName");
            // }

            // Step 6: Check if the same timeslot is already booked by ANY other owner/tenant for this helper
            $helperTimeslotQuery = "SELECT hfr.id, o.owntenant_name, hfr.flat_number, hfr.block_number, hfr.booking_timeslot
                                  FROM vtiger_helper_flat_relation hfr
                                  JOIN vtiger_owner o ON hfr.owner_id = o.ownerid
                                  WHERE hfr.helper_id = ? AND hfr.status = 1 AND hfr.owner_id != ?";
            $helperTimeslotResult = $adb->pquery($helperTimeslotQuery, [$helperId, $ownerId]);
            
            if ($helperTimeslotResult && $adb->num_rows($helperTimeslotResult) > 0) {
                while ($row = $adb->fetch_array($helperTimeslotResult)) {
                    $bookedTimeslots = $row['booking_timeslot'];
                    
                    // Parse the booked timeslots
                    $bookedSlots = [];
                    if (strpos($bookedTimeslots, ' |##| ') !== false) {
                        $bookedSlots = explode(' |##| ', $bookedTimeslots);
                    } else if (strpos($bookedTimeslots, ',') !== false) {
                        $bookedSlots = explode(',', $bookedTimeslots);
                    } else {
                        $bookedSlots = [$bookedTimeslots];
                    }
                    
                    $bookedSlots = array_map('trim', $bookedSlots);
                    
                    if (in_array(trim($bookingTimeslot), $bookedSlots)) {
                        $bookedByName = $row['owntenant_name'];
                        $bookedFlat = $row['flat_number'];
                        $bookedBlock = $row['block_number'];
                        throw new Exception("This timeslot is already booked by $bookedByName from $bookedBlock - $bookedFlat");
                    }
                }
            }

            // Step 7: Fetch block name from vtiger_socblocks
            $blockQuery = "SELECT blockname FROM vtiger_socblocks WHERE socblocksid = ?";
            $blockResult = $adb->pquery($blockQuery, [$blockId]);
            $blockName = ($blockResult && $adb->num_rows($blockResult) > 0) 
                         ? $adb->query_result($blockResult, 0, 'blockname') 
                         : 'Unknown Block';

            // Step 8: Fetch society name from vtiger_plat
            $societyQuery = "SELECT platname FROM vtiger_plat WHERE platid = ?";
            $societyResult = $adb->pquery($societyQuery, [$societyId]);
            $societyName = ($societyResult && $adb->num_rows($societyResult) > 0) 
                           ? $adb->query_result($societyResult, 0, 'platname') 
                           : 'Unknown Society';

            // Step 9a: Check if owner already has this helper added (any timeslot)
            $existingRelationQuery = "SELECT id, booking_timeslot 
                                    FROM vtiger_helper_flat_relation 
                                    WHERE helper_id = ? AND owner_id = ? AND status = 1";
            $existingRelationResult = $adb->pquery($existingRelationQuery, [$helperId, $ownerId]);
            
            $bookingId = null;
            $isUpdate = false;
            
            if ($existingRelationResult && $adb->num_rows($existingRelationResult) > 0) {
                // Owner already has this helper - UPDATE existing record with additional timeslot
                $existingBookingId = $adb->query_result($existingRelationResult, 0, 'id');
                $existingTimeslots = $adb->query_result($existingRelationResult, 0, 'booking_timeslot');
                
                // FIXED: Use consistent separator format (|##|)
                $combinedTimeslots = $existingTimeslots ? $existingTimeslots . '|##|' . $bookingTimeslot : $bookingTimeslot;
                
                $updateQuery = "UPDATE vtiger_helper_flat_relation 
                              SET booking_timeslot = ? 
                              WHERE id = ?";
                $updateResult = $adb->pquery($updateQuery, [$combinedTimeslots, $existingBookingId]);
                
                if (!$updateResult) {
                    throw new Exception('Failed to update helper booking with additional timeslot');
                }
                
                $bookingId = (string)$existingBookingId;
                $isUpdate = true;
                
            } else {
                // Step 9b: Insert new helper-flat relationship with booking timeslot (original flow)
                $insertQuery = "INSERT INTO vtiger_helper_flat_relation 
                              (helper_id, block_number, flat_number, booking_timeslot, owner_id) 
                              VALUES (?, ?, ?, ?, ?)";
                $insertResult = $adb->pquery($insertQuery, [
                    $helperId,
                    $blockName,
                    $societyName,
                    $bookingTimeslot,
                    $ownerId
                ]);

                if (!$insertResult) {
                    throw new Exception('Failed to add helper to flat with timeslot booking');
                }

                // Get the inserted booking ID
                $bookingId = (string)$adb->database->Insert_ID();
                $isUpdate = false;
            }

            // Step 10: Update the main helper record's addtoflat status (unchanged)
            $updateQuery = "UPDATE vtiger_domestichelp 
                          SET addtoflat = '1' 
                          WHERE domestichelpid = ?";
            $adb->pquery($updateQuery, [$helperId]);

            // Step 11: Get helper details for response (unchanged)
            $helperDetailsQuery = "SELECT domhelp_name, domhelp_type 
                                 FROM vtiger_domestichelp 
                                 WHERE domestichelpid = ?";
            $helperDetailsResult = $adb->pquery($helperDetailsQuery, [$helperId]);
            $helperName = $adb->query_result($helperDetailsResult, 0, 'domhelp_name');
            $helperType = $adb->query_result($helperDetailsResult, 0, 'domhelp_type');

            // Step 12: Get final timeslots for response
            $finalTimeslotsQuery = "SELECT booking_timeslot 
                                  FROM vtiger_helper_flat_relation 
                                  WHERE id = ?";
            $finalTimeslotsResult = $adb->pquery($finalTimeslotsQuery, [$bookingId]);
            $finalTimeslots = $adb->query_result($finalTimeslotsResult, 0, 'booking_timeslot');

            // Step 13: Prepare success response with updated message
            $statusMessage = $isUpdate 
                ? 'Additional timeslot successfully added to existing helper booking'
                : 'Helper successfully added to flat with timeslot booking';
                
            $response->setResult([
                'statuscode' => 0,
                'helper_id' => $helperId,
                'helper_name' => $helperName,
                'helper_type' => $helperType,
                'block_name' => $blockName,
                'society_name' => $societyName,
                'booked_timeslot' => $bookingTimeslot, 
                'all_timeslots' => $finalTimeslots,
                'booking_id' => $bookingId,
                'is_update' => $isUpdate 
            ]);
            $response->setApiSucessMessage($statusMessage);
            return $response;

        } catch (Exception $e) {
            error_log("AddToFlat Error: " . $e->getMessage());

            $errorResponse = new Mobile_API_Response();
            $errorResponse->setResult([
                'statuscode' => 1,
                'statusMessage' => $e->getMessage()
            ]);
            return $errorResponse;
        }
    }
}
?>