<?php

include_once dirname(__FILE__) . '/models/SearchFilter.php';
include_once dirname(__FILE__) . '/models/Paging.php';

class Mobile_WS_AmenitiesTimeSlot extends Mobile_WS_Controller {
    
    function getSearchFilterModel($module, $search) {
		return Mobile_WS_SearchFilterModel::modelWithCriterias($module, Zend_JSON::decode($search));
	}

	function getPagingModel(Mobile_API_Request $request) {
		$page = $request->get('page', 0);
		return Mobile_WS_PagingModel::modelWithPageStart($page);
	}

  
    private function convertDateFormat($dateString) {
        try {
            // First try to parse the incoming date format "30 May 2025"
            $date = DateTime::createFromFormat('d M Y', $dateString);
            if ($date) {
                return $date->format('Y-m-d');
            }
            
            // If that fails, try other common formats
            $date = DateTime::createFromFormat('d F Y', $dateString); // "30 May 2025"
            if ($date) {
                return $date->format('Y-m-d');
            }
            
            // If already in Y-m-d format, return as is
            $date = DateTime::createFromFormat('Y-m-d', $dateString);
            if ($date) {
                return $dateString;
            }
            
            // Last resort: try to create from any format
            $date = new DateTime($dateString);
            return $date->format('Y-m-d');
            
        } catch (Exception $e) {
            // If all parsing fails, return original string
            return $dateString;
        }
    }

    public function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        
        $action = $request->get('action');
        $amenitiesId = $request->get('amenitiesid');
        $date = $request->get('date');
        
        // Convert date format if needed
        if (!empty($date)) {
            $date = $this->convertDateFormat($date);
        }
        
        if (empty($action)) {
            $response->setError(100, "Action is missing");
            return $response;
        }
        
        switch($action) {
            case 'getAvailableSlots':
                return $this->getAvailableSlots($response, $amenitiesId, $date);
            case 'bookSlot':
                $timeSlot = $request->get('timeslot');
                return $this->bookSlot($response, $amenitiesId, $date, $timeSlot);
            case 'getMyBookings':
                return $this->getMyBookings($response);
            case 'cancelBooking':
                $bookingId = $request->get('bookingid');
                return $this->cancelBooking($response, $bookingId);
            default:
                $response->setError(101, "Invalid action");
                return $response;
        }
    }
    
    /**
     * Check if a time slot is in the future for today
     */
    private function isSlotInFuture($timeSlot, $requestedDate) {
        try {
            $currentDateTime = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
            $currentDate = $currentDateTime->format('Y-m-d');
            
            // If the requested date is not today, all slots are considered valid
            if ($requestedDate !== $currentDate) {
                return true;
            }
            
            // Parse the time slot
            if (!preg_match('/(\d+)-(\d+)\s*(AM|PM)/i', $timeSlot, $matches)) {
                return false;
            }
            
            $startHour = intval($matches[1]);
            $endHour = intval($matches[2]);
            $period = strtoupper($matches[3]);
            
            // Determine periods for start and end times
            $startPeriod = $period;
            $endPeriod = $period;
            
            // Handle cross-period slots (e.g., 11-12 PM where start is AM and end is PM)
            if ($endHour == 12 && $period == 'PM' && $startHour != 12 && $startHour < 12) {
                $startPeriod = 'AM';
                $endPeriod = 'PM';
            }
            
            // Convert to 24-hour format
            if ($startPeriod === 'PM' && $startHour < 12) {
                $startHour += 12;
            } else if ($startPeriod === 'AM' && $startHour === 12) {
                $startHour = 0;
            }
            
            if ($endPeriod === 'PM' && $endHour < 12) {
                $endHour += 12;
            } else if ($endPeriod === 'AM' && $endHour === 12) {
                $endHour = 0;
            }
            
            // Create DateTime objects for the slot
            $requestedDateObj = new DateTime($requestedDate, new DateTimeZone('Asia/Kolkata'));
            $slotEndTime = clone $requestedDateObj;
            $slotEndTime->setTime($endHour, 0, 0);
            
            // Handle overnight slots
            if ($endHour < $startHour) {
                $slotEndTime->modify('+1 day');
            }
            
            // Check if slot end time is in the future
            return $currentDateTime < $slotEndTime;
            
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Get all available time slots for a specific amenity and date
    **/
    private function getAvailableSlots($response, $amenitiesId, $date) {
        global $adb, $current_user;
        
        if (empty($amenitiesId) || empty($date)) {
            $response->setError(102, "Amenity ID and date are required");
            return $response;
        }
        
        $amenityQuery = "SELECT 
                        amenitiesid, 
                        amenities_title, 
                        amenities_desc,
                        amenities_available_slot,
                        amenities_startingtime,
                        amenities_endingtime,
                        amenetites_available_days AS amenities_available_days
                    FROM vtiger_amenities 
                    WHERE amenitiesid = ?";
        $amenityResult = $adb->pquery($amenityQuery, array($amenitiesId));
        if (!$amenityResult) {
            $response->setError(103, "Error querying amenity: " . $adb->database->ErrorMsg());
            return $response;
        }
        
        if ($adb->num_rows($amenityResult) == 0) {
            $response->setError(103, "Amenity not found");
            return $response;
        }
        
        $amenityDetails = array(
            'id' => $adb->query_result($amenityResult, 0, 'amenitiesid'),
            'title' => html_entity_decode($adb->query_result($amenityResult, 0, 'amenities_title')),
            'description' => $adb->query_result($amenityResult, 0, 'amenities_desc')
        );
        $availableSlot = $adb->query_result($amenityResult, 0, 'amenities_available_slot');
        $startingTime = $adb->query_result($amenityResult, 0, 'amenities_startingtime');
        $endingTime = $adb->query_result($amenityResult, 0, 'amenities_endingtime');
        $availableDays = $adb->query_result($amenityResult, 0, 'amenities_available_days');
        
        if (empty($availableSlot)) {
            $response->setError(104, "No time slots defined for this amenity");
            return $response;
        }
   
        $dateObj = new DateTime($date);
        $dayOfWeek = $dateObj->format('l'); 

        if ($availableDays !== 'All Days' && strpos($availableDays, $dayOfWeek) === false) {
            $response->setError(114, "Amenity is not available on " . $dayOfWeek);
            return $response;
        }
        
        $timeSlots = explode('|##|', $availableSlot);

        $currentDateTime = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
        $currentDate = $currentDateTime->format('Y-m-d');
 
        $isToday = ($currentDate === $date);
        
        $bookingQuery = "SELECT booking_timeslot 
                        FROM vtiger_booking 
                        WHERE amenitiesid = ? 
                        AND booking_date = ?
                        AND booking_status != 'Booking Cancelled' 
                        AND booking_status != 'Refund Completed'
                        AND transaction_status != 'Refunded'
                        AND booking_approval_status != 'Rejected'";
                        
        $bookingResult = $adb->pquery($bookingQuery, array($amenitiesId, $date));
        
        $bookedSlots = [];
        $numRows = $adb->num_rows($bookingResult);
        for ($i = 0; $i < $numRows; $i++) {
            $bookedSlots[] = trim($adb->query_result($bookingResult, $i, 'booking_timeslot'));
        }
        
        // Check if amenity is currently open (for today only)
        if ($isToday) {
            $requestedDateObj = new DateTime($date, new DateTimeZone('Asia/Kolkata'));
            
            $amenityStartParts = explode(':', $startingTime);
            $amenityStartTime = clone $requestedDateObj;
            $amenityStartTime->setTime(
                intval($amenityStartParts[0]), 
                intval($amenityStartParts[1] ?? 0), 
                intval($amenityStartParts[2] ?? 0)
            );
            
            $amenityEndParts = explode(':', $endingTime);
            $amenityEndTime = clone $requestedDateObj;
            $amenityEndTime->setTime(
                intval($amenityEndParts[0]), 
                intval($amenityEndParts[1] ?? 0), 
                intval($amenityEndParts[2] ?? 0)
            );
           
            // if ($currentDateTime < $amenityStartTime || $currentDateTime > $amenityEndTime) {
            //     $response->setError(104, "No available slots for today. Amenity is closed.");
            //     return $response;
            // }
        }
        
        // Process all slots
        $allSlots = [];
        $slotIndex = 0;
        
        foreach ($timeSlots as $slot) {
            $slot = trim($slot);
            
            // For today, check if slot is in the future
            if ($isToday && !$this->isSlotInFuture($slot, $date)) {
                continue; // Skip past slots for today
            }
            
            $isBooked = in_array($slot, $bookedSlots);
            $allSlots[] = array(
                'id' => ++$slotIndex,
                'time_slot' => $slot,
                'available' => !$isBooked
            );
        }
        
        // If no slots available for today
        if ($isToday && empty($allSlots)) {
            $response->setResult(array(
                'amenity' => $amenityDetails,
                'date' => $date,
                'available_slots' => []
            ));
            $response->setApiSucessMessage('No available slots for today');
            return $response;
        }
        
        $response->setResult(array(
            'amenity' => $amenityDetails,
            'date' => $date,
            'available_slots' => $allSlots,
            'booked_slots' => $bookedSlots
        ));
        
        $response->setApiSucessMessage('Successfully fetched available slots');
        return $response;
    }
    
    /**
     * Book a time slot for the current user
    **/
    private function bookSlot($response, $amenitiesId, $date, $timeSlot) {
        global $adb, $current_user;
        
        if (empty($amenitiesId) || empty($date) || empty($timeSlot)) {
            $response->setError(102, "Amenity ID, date, and time slot are required");
            return $response;
        }
        
        // Check if the day is available for booking
        $dayQuery = "SELECT amenetites_available_days AS amenities_available_days 
                    FROM vtiger_amenities 
                    WHERE amenitiesid = ?";
        $dayResult = $adb->pquery($dayQuery, array($amenitiesId));
        
        if ($adb->num_rows($dayResult) == 0) {
            $response->setError(103, "Amenity not found");
            return $response;
        }
        
        $availableDays = $adb->query_result($dayResult, 0, 'amenities_available_days');
        $dateObj = new DateTime($date);
        $dayOfWeek = $dateObj->format('l');
        
        if ($availableDays !== 'All' && strpos($availableDays, $dayOfWeek) === false) {
            $response->setError(114, "Amenity is not available on " . $dayOfWeek);
            return $response;
        }
        
        // Check if trying to book a past slot for today
        $currentDate = (new DateTime('now', new DateTimeZone('Asia/Kolkata')))->format('Y-m-d');
        if ($date === $currentDate && !$this->isSlotInFuture($timeSlot, $date)) {
            $response->setError(115, "Cannot book past time slots");
            return $response;
        }
        
        $checkQuery = "SELECT COUNT(*) as count 
                      FROM vtiger_booking 
                      WHERE amenitiesid = ? 
                      AND booking_date = ? 
                      AND booking_timeslot = ?";
        $checkResult = $adb->pquery($checkQuery, array($amenitiesId, $date, $timeSlot));
        
        $count = $adb->query_result($checkResult, 0, 'count');
        if ($count > 0) {
            $response->setError(105, "This time slot is already booked");
            return $response;
        }
        
        // Check if amenity exists
        $amenityQuery = "SELECT amenities_title 
                        FROM vtiger_amenities 
                        WHERE amenitiesid = ?";
        $amenityResult = $adb->pquery($amenityQuery, array($amenitiesId));
        
        if ($adb->num_rows($amenityResult) == 0) {
            $response->setError(103, "Amenity not found");
            return $response;
        }
        
        $amenityTitle = html_entity_decode($adb->query_result($amenityResult, 0, 'amenities_title'));
        
        // Generate booking number
        $bookingNo = 'BK' . rand(1000, 9999);
        
        // Get the next available booking ID
        $bookingId = $this->getNextId('vtiger_crmentity');
        
        // Insert booking record
        $insertQuery = "INSERT INTO vtiger_booking 
                        (bookingid, booking_no, booking_date, booking_status, booking_timeslot, amenitiesid) 
                        VALUES (?, ?, ?, ?, ?, ?)";
        $insertResult = $adb->pquery($insertQuery, array(
            $bookingId, 
            $bookingNo, 
            $date, 
            'Approval Pending', 
            $timeSlot, 
            $amenitiesId
        ));
        
        if (!$insertResult) {
            $errorMessage = $adb->database->ErrorMsg();
            $response->setError(106, "Failed to create booking: " . $errorMessage);
            return $response;
        }
        
        // Add entry in crmentity table
        $crmid = $bookingId;
        $now = date('Y-m-d H:i:s');
        $crmEntityQuery = "INSERT INTO vtiger_crmentity 
                          (crmid, smcreatorid, smownerid, modifiedby, setype, createdtime, modifiedtime) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)";
        $crmEntityResult = $adb->pquery($crmEntityQuery, array(
            $crmid, 
            $current_user->id, 
            $current_user->id, 
            $current_user->id, 
            'Booking', 
            $now, 
            $now
        ));
        
        if (!$crmEntityResult) {
            $errorMessage = $adb->database->ErrorMsg();
            $response->setError(107, "Failed to create CRM entity: " . $errorMessage);
            return $response;
        }
        
        $response->setResult(array(
            'booking_id' => $bookingId,
            'booking_no' => $bookingNo,
            'amenity_id' => $amenitiesId,
            'amenity_title' => $amenityTitle,
            'date' => $date,
            'time_slot' => $timeSlot,
            'status' => 'Approval Pending'
        ));
        
        $response->setApiSucessMessage('Booking successful');
        return $response;
    }

    /**
     * Get all bookings for the current user
     **/
    // private function getMyBookings($response) {
    //     global $adb, $current_user, $site_URL;
        
    //     $request = new Mobile_API_Request();
    //     $filterId = $request->get('filterid');
        
    //     $page = 1; 
    //     if($request->has('page')) {
    //         $page = $request->get('page');
    //     } else if(isset($_REQUEST['page'])) {
    //         $page = $_REQUEST['page'];
    //     } else if(isset($_POST['page'])) {
    //         $page = $_POST['page'];
    //     }
        
    //     $page = intval($page);
    //     if($page < 1) $page = 1;
        
    //     $orderBy = $request->getForSql('orderBy');
    //     $sortOrder = $request->getForSql('sortOrder');

    //     $isFacilityManager = $this->isUserFacilityManager($current_user->id);

    //     $baseQuery = "SELECT 
    //                     b.*,
    //                     a.amenities_title,
    //                     a.amenities_location,
    //                     a.amenities_booking,
    //                     c.createdtime,
    //                     c.modifiedtime,
    //                     c.smcreatorid
    //                 FROM vtiger_booking b
    //                 JOIN vtiger_crmentity c ON b.bookingid = c.crmid
    //                 JOIN vtiger_amenities a ON b.amenitiesid = a.amenitiesid
    //                 WHERE c.deleted = 0";

    //     $queryParams = [];

    //     if (!$isFacilityManager) {
    //         $baseQuery .= " AND c.smcreatorid = ?";
    //         $queryParams[] = $current_user->id;
    //     }
        
    //     if (!empty($orderBy) && !empty($sortOrder)) {
    //         $baseQuery .= " ORDER BY " . $orderBy . " " . $sortOrder;
    //     } else {
    //         $baseQuery .= " ORDER BY c.createdtime DESC";
    //     }
        
    //     $pagingModel = new Vtiger_Paging_Model();
    //     $pageLimit = $pagingModel->getPageLimit();
        
    //     $startIndex = ($page - 1) * $pageLimit;

    //     $baseQuery .= " LIMIT " . $startIndex . ", " . ($pageLimit + 1);
            
    //     $result = $adb->pquery($baseQuery, $queryParams);
        
    //     if (!$result) {
    //         $response->setError(108, "Failed to fetch bookings: " . $adb->database->ErrorMsg());
    //         return $response;
    //     }
        
    //     $bookings = [];

    //     while ($row = $adb->fetch_array($result)) {
    //         $bookingId = $row['bookingid'];
            
    //         // Fetch attachment fields and their contents
    //         $attachmentFields = [
    //             'booking_paymentpic' => [],
    //             'booking_refundpic' => [],
    //         ];
            
    //         // Fetch all attachments associated with the booking
    //         $attachmentResult = $adb->pquery(
    //             'SELECT attachmentsid FROM vtiger_seattachmentsrel WHERE crmid = ?',
    //             array($bookingId)
    //         );
        
    //         if ($adb->num_rows($attachmentResult) > 0) {
    //             for ($i = 0; $i < $adb->num_rows($attachmentResult); $i++) {
    //                 $attachmentsid = $adb->query_result($attachmentResult, $i, 'attachmentsid');
                
    //                 $attachmentDetailsResult = $adb->pquery(
    //                     'SELECT path, storedname, name, subject FROM vtiger_attachments WHERE attachmentsid = ?',
    //                     array($attachmentsid)
    //                 );
                
    //                 if ($adb->num_rows($attachmentDetailsResult) > 0) {
    //                     $path = $adb->query_result($attachmentDetailsResult, 0, 'path');
    //                     $storedname = $adb->query_result($attachmentDetailsResult, 0, 'storedname');
    //                     $name = $adb->query_result($attachmentDetailsResult, 0, 'name') ?: $storedname;
    //                     $subject = $adb->query_result($attachmentDetailsResult, 0, 'subject');
                        
    //                     $doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
                    
    //                     $attachmentObj = [
    //                         'urlpath' => $doc_url,
    //                         'loadimage' => '',
    //                         'name' => $name,
    //                         'attachmentsid' => $attachmentsid
    //                     ];
                        
    //                     // Categorize attachment based on subject
    //                     if (stripos($subject, 'booking_paymentpic') !== false) {
    //                         $attachmentFields['booking_paymentpic'][] = $attachmentObj;
    //                     } elseif (stripos($subject, 'booking_refundpic') !== false) {
    //                         $attachmentFields['booking_refundpic'][] = $attachmentObj;
    //                     }
    //                 }
    //             }
    //         }
            
    //         $bookingData = [
    //             'booking_id' => '121x'.$bookingId,
    //             'booking_no' => $row['booking_no'],
    //             'booking_date' => $this->formatDate($row['booking_date']),
    //             'raw_date' => $row['booking_date'],
    //             'status' => $row['booking_status'],
    //             'booking_timeslot' => $row['booking_timeslot'],
    //             'transaction_status' => $row['transaction_status'],
    //             'booking_approval_status' => $row['booking_approval_status'],
    //             'cancellation_reason' => $row['cancellation_reason'],
    //             'rejection_reason' => $row['rejection_reason'],
    //             'transactionid' => $row['transactionid'],
    //             'amenity_id' => $row['amenitiesid'],
    //             'amenity_title' => html_entity_decode($row['amenities_title']),
    //             'amenity_booking' => $row['amenities_booking'],
    //             'amenity_location' => $row['amenities_location'],
    //             'created_time' => $this->formatDateTime($row['createdtime']),
    //             'modified_time' => $this->formatDateTime($row['modifiedtime']),
    //             'smcreatorid' => $row['smcreatorid'],
    //             'created_by' => $this->fetchUserNameById($row['smcreatorid']),
    //             'block_details' => $this->getOwnerDetails($row['smcreatorid'])
    //         ];
            
    //         // Add the attachment fields to the booking data
    //         foreach ($attachmentFields as $fieldName => $attachments) {
    //             if (!empty($attachments)) {
    //                 $bookingData[$fieldName] = $attachments;
    //             }
    //         }
            
    //         $bookings[] = $bookingData;
    //     }

    //     $moreBookings = false;
    //     if (count($bookings) > $pageLimit) {
    //         $moreBookings = true;
    //         array_pop($bookings); 
    //     }

    //     $response->setResult([
    //         'bookings' => $bookings,
    //         'selectedFilter' => $filterId,
    //         'bookings_per_page' => $pageLimit,
    //         'moreBookings' => $moreBookings,
    //         'orderBy' => $orderBy,
    //         'sortOrder' => $sortOrder,
    //         'page' => $page,
    //     ]);

    //     $response->setApiSucessMessage('Successfully Fetched Data');
    //     return $response;
    // }
    private function getMyBookings($response) {
        global $adb, $current_user, $site_URL;
        
        $request = new Mobile_API_Request();
        $filterId = $request->get('filterid');
        
        $page = 1; 
        if($request->has('page')) {
            $page = $request->get('page');
        } else if(isset($_REQUEST['page'])) {
            $page = $_REQUEST['page'];
        } else if(isset($_POST['page'])) {
            $page = $_POST['page'];
        }
        
        $page = intval($page);
        if($page < 1) $page = 1;
        
        $orderBy = $request->getForSql('orderBy');
        $sortOrder = $request->getForSql('sortOrder');

        $isFacilityManager = $this->isUserFacilityManager($current_user->id);

        $baseQuery = "SELECT 
                        b.*,
                        a.amenities_title,
                        a.amenities_location,
                        a.amenities_booking,
                        c.createdtime,
                        c.modifiedtime,
                        c.smcreatorid
                    FROM vtiger_booking b
                    JOIN vtiger_crmentity c ON b.bookingid = c.crmid
                    JOIN vtiger_amenities a ON b.amenitiesid = a.amenitiesid
                    WHERE c.deleted = 0";

        $queryParams = [];

        if (!$isFacilityManager) {
            $baseQuery .= " AND c.smcreatorid = ?";
            $queryParams[] = $current_user->id;
        }
        
        if (!empty($orderBy) && !empty($sortOrder)) {
            $baseQuery .= " ORDER BY " . $orderBy . " " . $sortOrder;
        } else {
            $baseQuery .= " ORDER BY c.createdtime DESC";
        }
        
        $pagingModel = new Vtiger_Paging_Model();
        $pageLimit = $pagingModel->getPageLimit();
        
        $startIndex = ($page - 1) * $pageLimit;

        $baseQuery .= " LIMIT " . $startIndex . ", " . ($pageLimit + 1);
            
        $result = $adb->pquery($baseQuery, $queryParams);
        
        if (!$result) {
            $response->setError(108, "Failed to fetch bookings: " . $adb->database->ErrorMsg());
            return $response;
        }
        
        // Fetch QR code information once
        $qrcodeSql = 'SELECT a.accountid, q.qrcodeid FROM vtiger_account a
                    INNER JOIN vtiger_qrcode q ON q.accountid = a.accountid
                    ORDER BY a.accountid DESC
                    LIMIT 1';
        $qrcodeResult = $adb->pquery($qrcodeSql, []);
        $qrcodeId = null;
        if ($qrcodeResult && $adb->num_rows($qrcodeResult) > 0) {
            $qrcode = $adb->query_result($qrcodeResult, 0, 'qrcodeid');
            $qrcodeId = '105x' . $qrcode;
        }
        
        $bookings = [];

        while ($row = $adb->fetch_array($result)) {
            $bookingId = $row['bookingid'];
            
            // Fetch attachment fields and their contents
            $attachmentFields = [
                'booking_paymentpic' => [],
                'booking_refundpic' => [],
            ];
            
            // Fetch all attachments associated with the booking
            $attachmentResult = $adb->pquery(
                'SELECT attachmentsid FROM vtiger_seattachmentsrel WHERE crmid = ?',
                array($bookingId)
            );
        
            if ($adb->num_rows($attachmentResult) > 0) {
                for ($i = 0; $i < $adb->num_rows($attachmentResult); $i++) {
                    $attachmentsid = $adb->query_result($attachmentResult, $i, 'attachmentsid');
                
                    $attachmentDetailsResult = $adb->pquery(
                        'SELECT path, storedname, name, subject FROM vtiger_attachments WHERE attachmentsid = ?',
                        array($attachmentsid)
                    );
                
                    if ($adb->num_rows($attachmentDetailsResult) > 0) {
                        $path = $adb->query_result($attachmentDetailsResult, 0, 'path');
                        $storedname = $adb->query_result($attachmentDetailsResult, 0, 'storedname');
                        $name = $adb->query_result($attachmentDetailsResult, 0, 'name') ?: $storedname;
                        $subject = $adb->query_result($attachmentDetailsResult, 0, 'subject');
                        
                        $doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
                    
                        $attachmentObj = [
                            'urlpath' => $doc_url,
                            'loadimage' => '',
                            'name' => $name,
                            'attachmentsid' => $attachmentsid
                        ];
                        
                        // Categorize attachment based on subject
                        if (stripos($subject, 'booking_paymentpic') !== false) {
                            $attachmentFields['booking_paymentpic'][] = $attachmentObj;
                        } elseif (stripos($subject, 'booking_refundpic') !== false) {
                            $attachmentFields['booking_refundpic'][] = $attachmentObj;
                        }
                    }
                }
            }
            
            $bookingData = [
                'booking_id' => '121x'.$bookingId,
                'booking_no' => $row['booking_no'],
                'booking_date' => $this->formatDate($row['booking_date']),
                'raw_date' => $row['booking_date'],
                'status' => $row['booking_status'],
                'booking_timeslot' => $row['booking_timeslot'],
                'transaction_status' => $row['transaction_status'],
                'booking_approval_status' => $row['booking_approval_status'],
                'cancellation_reason' => $row['cancellation_reason'],
                'rejection_reason' => $row['rejection_reason'],
                'transactionid' => $row['transactionid'],
                'amenity_id' => $row['amenitiesid'],
                'amenity_title' => html_entity_decode($row['amenities_title']),
                'amenity_booking' => $row['amenities_booking'],
                'amenity_location' => $row['amenities_location'],
                'created_time' => $this->formatDateTime($row['createdtime']),
                'modified_time' => $this->formatDateTime($row['modifiedtime']),
                'smcreatorid' => $row['smcreatorid'],
                'created_by' => $this->fetchUserNameById($row['smcreatorid']),
                'block_details' => $this->getOwnerDetails($row['smcreatorid']),
                'qrcodeid' => $qrcodeId // Add QR code ID to each booking
            ];
            
            // Add the attachment fields to the booking data
            foreach ($attachmentFields as $fieldName => $attachments) {
                if (!empty($attachments)) {
                    $bookingData[$fieldName] = $attachments;
                }
            }
            
            $bookings[] = $bookingData;
        }

        $moreBookings = false;
        if (count($bookings) > $pageLimit) {
            $moreBookings = true;
            array_pop($bookings); 
        }

        $response->setResult([
            'bookings' => $bookings,
            'selectedFilter' => $filterId,
            'bookings_per_page' => $pageLimit,
            'moreBookings' => $moreBookings,
            'orderBy' => $orderBy,
            'sortOrder' => $sortOrder,
            'page' => $page,
            'qrcodeid' => $qrcodeId // Also include at response level if needed
        ]);

        $response->setApiSucessMessage('Successfully Fetched Data');
        return $response;
    }

    /**
     * Check if the user is a facility manager
     */
    private function isUserFacilityManager($userId) {
        global $adb;
        
        $query = "SELECT COUNT(*) as count 
                FROM vtiger_user2role u2r
                JOIN vtiger_role r ON u2r.roleid = r.roleid
                WHERE u2r.userid = ? 
                AND r.rolename LIKE '%Facility Manager%'";
        
        $result = $adb->pquery($query, array($userId));
        $count = $adb->query_result($result, 0, 'count');
        
        return ($count > 0);
    }
    
    /*Cancel a booking and make the slot available again*/
    private function cancelBooking($response, $bookingId) {
        global $adb, $current_user;
        
        if (empty($bookingId)) {
            $response->setError(109, "Booking ID is required");
            return $response;
        }
        
        $adb->startTransaction();
        
        try {
            $checkQuery = "SELECT b.booking_no, b.booking_date, b.booking_timeslot, b.amenitiesid, b.booking_status, 
                           b.transaction_status, a.amenities_title
                          FROM vtiger_booking b
                          JOIN vtiger_crmentity c ON b.bookingid = c.crmid
                          JOIN vtiger_amenities a ON b.amenitiesid = a.amenitiesid
                          WHERE b.bookingid = ? AND c.deleted = 0";
            $checkResult = $adb->pquery($checkQuery, array($bookingId));
            
            if ($adb->num_rows($checkResult) == 0) {
                $response->setError(110, "Booking not found or does not belong to you");
                $adb->rollbackTransaction();
                return $response;
            }
            
            $currentStatus = $adb->query_result($checkResult, 0, 'booking_status');
            if ($currentStatus === 'Booking Cancelled') {
                $response->setError(112, "Booking is already cancelled");
                $adb->rollbackTransaction();
                return $response;
            }
            
            $transactionStatus = $adb->query_result($checkResult, 0, 'transaction_status');
            
            $bookingDetails = array(
                'booking_no' => $adb->query_result($checkResult, 0, 'booking_no'),
                'date' => $adb->query_result($checkResult, 0, 'booking_date'),
                'time_slot' => $adb->query_result($checkResult, 0, 'booking_timeslot'),
                'amenity_id' => $adb->query_result($checkResult, 0, 'amenitiesid'),
                'amenity_title' => $adb->query_result($checkResult, 0, 'amenities_title')
            );

            if ($transactionStatus === 'Paid') {
                $updateQuery = "UPDATE vtiger_booking 
                               SET booking_status = 'Booking Cancelled', transaction_status = 'Refund in Progress'
                               WHERE bookingid = ?";
                $updateResult = $adb->pquery($updateQuery, array($bookingId));
                
                $bookingDetails['transaction_status'] = 'Refund in Progress';
            } else {
                $updateQuery = "UPDATE vtiger_booking 
                               SET booking_status = 'Booking Cancelled'
                               WHERE bookingid = ?";
                $updateResult = $adb->pquery($updateQuery, array($bookingId));
            }
            
            if (!$updateResult) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(111, "Failed to cancel booking: " . $errorMessage);
                $adb->rollbackTransaction();
                return $response;
            }
            
            $adb->completeTransaction();
            
            $response->setResult(array(
                'booking_id' => $bookingId,
                'booking_details' => $bookingDetails,
                'status' => 'Booking Cancelled',
                'transaction_status' => ($transactionStatus === 'Paid') ? 'Refund in Progress' : $transactionStatus
            ));
            
            $response->setApiSucessMessage('Booking Cancelled successfully');
            return $response;
        } catch (Exception $e) {
            $adb->rollbackTransaction();
            $response->setError(113, "An unexpected error occurred: " . $e->getMessage());
            return $response;
        }
    }
    
    /**
     * Get the next ID for a table
     */
    private function getNextId($tableName) {
        global $adb;
        
        $result = $adb->pquery("SELECT MAX(crmid) as max_id FROM $tableName", array());
        $maxId = $adb->query_result($result, 0, 'max_id');
        
        return $maxId ? $maxId + 1 : 1;
    }
    
    /**
     * Format date
     */
    private function formatDate($value) {
        if (empty($value)) {
            return '';
        }
        
        try {
            $date = new DateTime($value);
            return $date->format('d M Y');
        } catch (Exception $e) {
            return $value;
        }
    }
    
    /**
     * Format date and time
     **/
    private function formatDateTime($value) {
        if (empty($value)) {
            return '';
        }
        
        try {
            $date = DateTime::createFromFormat('Y-m-d H:i:s', $value);
            if (!$date) {
                $date = DateTime::createFromFormat('d/m/Y h:i A', $value);
            }
            
            if ($date) {
                $date->setTimezone(new DateTimeZone('UTC'));
                $date->setTimezone(new DateTimeZone('Asia/Kolkata'));
                
                // Format the date
                return $date->format('d M Y | h:i A');
            }
            return $value;
        } catch (Exception $e) {
            print_r("Date parsing error: " . $e->getMessage());
            return $value;
        }
    }

    function fetchUserNameById($userId) {
        global $adb;
    
        if (is_numeric($userId)) {
            $query = "SELECT CONCAT(first_name, ' ', last_name) AS name FROM vtiger_users WHERE id = ?";
            $result = $adb->pquery($query, [$userId]);
            if ($adb->num_rows($result) > 0) {
                $userName = trim($adb->query_result($result, 0, 'name'));
            } else {
                $query = "SELECT groupname AS name FROM vtiger_groups WHERE groupid = ?";
                $result = $adb->pquery($query, [$userId]);
                if ($adb->num_rows($result) > 0) {
                    $userName = trim($adb->query_result($result, 0, 'name'));
                }
            }
        }
        return $userName;
    }

    function getOwnerDetails($userId) {
        global $adb;
        
		$userQuery = "SELECT user_name FROM vtiger_users WHERE id = ?";
		$userResult = $adb->pquery($userQuery, array($userId));
		
		if ($adb->num_rows($userResult) > 0) {
			$userName = $adb->query_result($userResult, 0, 'user_name');
			
			$ownerQuery = "SELECT 
							sb.blockname as block_name,
							sf.platname as flat_number,
							ac.accountname as society_name
						   FROM vtiger_owner o
						   LEFT JOIN vtiger_socblocks sb ON o.related_block = sb.socblocksid
						   LEFT JOIN vtiger_account ac ON o.related_society = ac.accountid
						   LEFT JOIN vtiger_plat sf ON o.related_flat = sf.platid
						   WHERE o.badge_no = ?";
			
			$ownerResult = $adb->pquery($ownerQuery, array($userName));
			
			if ($adb->num_rows($ownerResult) > 0) {
				return array(
					'block' => $adb->query_result($ownerResult, 0, 'block_name'),
					'society' => $adb->query_result($ownerResult, 0, 'flat_number'),
					'society_name' => $adb->query_result($ownerResult, 0, 'society_name')
				);
			}
		}
		
		return array('block' => '', 'society' => '', 'society_name' => '');
	}
}