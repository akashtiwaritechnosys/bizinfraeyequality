<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

class Mobile_WS_RemoveDomesticHelp extends Mobile_WS_Controller {
    
    function process(Mobile_API_Request $request) {
        global $current_user, $adb;
        
        $response = new Mobile_API_Response();
        $domesticHelpId = null;
        $bookingTimeslot = null;
        
        try {
            $current_user = $this->getActiveUser();

            if (!$current_user) {
                throw new Exception('User not authenticated', 401);
            }
            
            $domesticHelpId = $request->get('domestichelpid');
            $bookingTimeslot = $request->get('booking_timeslot'); 
            
            if (empty($domesticHelpId)) {
                throw new Exception('Domestic help ID is required', 400);
            }
            
            // Verify if the logged-in user is an owner or tenant
            $userSql = "SELECT ownerid, related_society, related_block, related_flat, owntenant_role, owntenant_name 
                       FROM vtiger_owner 
                       WHERE owntenant_email = ? 
                       AND owntenant_role IN ('Owner', 'Tenant') 
                       AND approval_status = 'Accepted'";
            
            $userResult = $adb->pquery($userSql, array($current_user->email1));
            
            if ($adb->num_rows($userResult) == 0) {
                throw new Exception('Only approved owners or tenants can remove domestic help', 403);
            }
            
            $userData = $adb->fetch_array($userResult);
            
            // Verify if the domestic help exists
            $helperSql = "SELECT dh.domestichelpid, dh.domhelp_name, dh.domhelp_type 
                         FROM vtiger_domestichelp dh 
                         INNER JOIN vtiger_crmentity ce ON ce.crmid = dh.domestichelpid 
                         WHERE dh.domestichelpid = ? 
                         AND ce.deleted = 0";
            
            $helperResult = $adb->pquery($helperSql, array($domesticHelpId));
            
            if ($adb->num_rows($helperResult) == 0) {
                throw new Exception('Domestic help record not found or already removed', 404);
            }
            
            $helperData = $adb->fetch_array($helperResult);
            
            // Check if the helper is associated with the current owner/tenant's flat
            $relationCheckSql = "SELECT id, booking_timeslot, block_number, flat_number 
                                FROM vtiger_helper_flat_relation 
                                WHERE helper_id = ? 
                                AND owner_id = ? 
                                AND status = 1";
            
            $relationParams = array($domesticHelpId, $userData['ownerid']);
            
            $relationResult = $adb->pquery($relationCheckSql, $relationParams);
            
            if ($adb->num_rows($relationResult) == 0) {
                throw new Exception('This domestic help is not associated with your flat', 404);
            }
            
            // Get all relations for this helper and owner
            $allRelations = [];
            for ($i = 0; $i < $adb->num_rows($relationResult); $i++) {
                $allRelations[] = [
                    'id' => $adb->query_result($relationResult, $i, 'id'),
                    'booking_timeslot' => $adb->query_result($relationResult, $i, 'booking_timeslot'),
                    'block_number' => $adb->query_result($relationResult, $i, 'block_number'),
                    'flat_number' => $adb->query_result($relationResult, $i, 'flat_number')
                ];
            }
            
            // Parse the timeslots to remove (handle both single and multiple)
            $timeSlotsToRemove = [];
            if (!empty($bookingTimeslot)) {
                // Handle different separators and normalize them
                $normalizedTimeslot = str_replace(['|\#\#|', '|##|'], '|##|', $bookingTimeslot);
                $timeSlotsToRemove = array_map('trim', explode('|##|', $normalizedTimeslot));
                $timeSlotsToRemove = array_filter($timeSlotsToRemove); // Remove empty values
            }
            
            $adb->startTransaction();
            
            try {
                $removedBookings = [];
                $processedTimeslots = [];
                
                foreach ($allRelations as $relation) {
                    $relationId = $relation['id'];
                    $existingTimeslot = $relation['booking_timeslot'];
                    
                    if (!empty($bookingTimeslot) && !empty($timeSlotsToRemove)) {
                        // Specific timeslot(s) removal
                        $existingSlots = array_map('trim', explode('|##|', $existingTimeslot));
                        $existingSlots = array_filter($existingSlots); // Remove empty values
                        
                        $updatedSlots = $existingSlots;
                        $removedSlots = [];
                        
                        // Remove each requested timeslot
                        foreach ($timeSlotsToRemove as $slotToRemove) {
                            $slotToRemove = trim($slotToRemove);
                            if (in_array($slotToRemove, $updatedSlots)) {
                                $updatedSlots = array_filter($updatedSlots, function($slot) use ($slotToRemove) {
                                    return trim($slot) !== $slotToRemove;
                                });
                                $removedSlots[] = $slotToRemove;
                                $processedTimeslots[] = $slotToRemove;
                            }
                        }
                        
                        // Update the relation based on remaining slots
                        if (count($updatedSlots) > 0) {
                            // Some slots remain, update the booking_timeslot
                            $newTimeslotStr = implode('|##|', array_values($updatedSlots));
                            $updateSql = "UPDATE vtiger_helper_flat_relation 
                                        SET booking_timeslot = ?, modified_time = NOW() 
                                        WHERE id = ?";
                            $adb->pquery($updateSql, array($newTimeslotStr, $relationId));
                        } else {
                            // No timeslots remain - deactivate the record
                            $updateSql = "UPDATE vtiger_helper_flat_relation 
                                        SET booking_timeslot = NULL, status = 0, modified_time = NOW() 
                                        WHERE id = ?";
                            $adb->pquery($updateSql, array($relationId));
                        }
                        
                        if (!empty($removedSlots)) {
                            $removedBookings[] = [
                                'relation_id' => $relationId,
                                'block_number' => $relation['block_number'],
                                'flat_number' => $relation['flat_number'],
                                'removed_timeslots' => $removedSlots,
                                'remaining_timeslots' => $updatedSlots
                            ];
                        }
                        
                    } else {
                        // Remove all bookings for this helper and owner
                        $updateSql = "UPDATE vtiger_helper_flat_relation 
                                     SET status = 0, booking_timeslot = NULL, modified_time = NOW() 
                                     WHERE id = ?";
                        $adb->pquery($updateSql, array($relationId));
                        
                        $removedBookings[] = [
                            'relation_id' => $relationId,
                            'block_number' => $relation['block_number'],
                            'flat_number' => $relation['flat_number'],
                            'removed_timeslots' => array_map('trim', explode('|##|', $existingTimeslot)),
                            'remaining_timeslots' => []
                        ];
                    }
                }
                
                // Validate that at least some timeslots were found and removed
                if (!empty($bookingTimeslot) && !empty($timeSlotsToRemove) && empty($processedTimeslots)) {
                    throw new Exception('None of the specified timeslots were found in your bookings', 404);
                }
                
                // Check if helper has any other active bookings with other owners
                $otherBookingsSql = "SELECT COUNT(*) as active_bookings 
                                    FROM vtiger_helper_flat_relation 
                                    WHERE helper_id = ? 
                                    AND status = 1";
                
                $otherBookingsResult = $adb->pquery($otherBookingsSql, array($domesticHelpId));
                $activeBookings = $adb->query_result($otherBookingsResult, 0, 'active_bookings');
                
                // If no other active bookings exist, update the helper's addtoflat status to 0
                if ($activeBookings == 0) {
                    $updateHelperSql = "UPDATE vtiger_domestichelp 
                                       SET addtoflat = '0' 
                                       WHERE domestichelpid = ?";
                    
                    $adb->pquery($updateHelperSql, array($domesticHelpId));
                }
                
                // Complete the transaction
                $adb->completeTransaction();
                
                // Prepare success response
                $totalRemovedSlots = 0;
                foreach ($removedBookings as $booking) {
                    $totalRemovedSlots += count($booking['removed_timeslots']);
                }
                
                $result = array(
                    'success' => true,
                    'statuscode' => 0,
                    'domestichelpid' => $domesticHelpId,
                    'helper_name' => $helperData['domhelp_name'],
                    'helper_type' => $helperData['domhelp_type'],
                    'removed_bookings_count' => count($removedBookings),
                    'total_removed_timeslots' => $totalRemovedSlots,
                    'removed_timeslots' => $processedTimeslots,
                    'helper_completely_removed' => ($activeBookings == 0),
                    'detailed_changes' => $removedBookings,
                    'removed_by' => $userData['owntenant_name'],
                    'removed_by_role' => $userData['owntenant_role'],
                    'requested_timeslots' => $timeSlotsToRemove
                );
                
                $response->setResult($result);
                $response->setApiSucessMessage((!empty($bookingTimeslot)) ? 
                                              "Helper booking(s) for " . count($processedTimeslots) . " timeslot(s) removed successfully" : 
                                              'All helper bookings removed successfully');
                
            } catch (Exception $e) {
                $adb->rollbackTransaction();
                throw $e;
            }
            
        } catch (Exception $e) {
            $result = array(
                'success' => false,
                'statuscode' => 1,
                'domestichelpid' => $domesticHelpId ?? '',
                'booking_timeslot' => $bookingTimeslot ?? '',
                'error' => $e->getMessage()
            );
            
            $response->setError($e->getCode(), $e->getMessage());
            $response->setResult($result);
        }
        
        return $response;
    }
    
    function requireLogin() {
        return true;
    }
}