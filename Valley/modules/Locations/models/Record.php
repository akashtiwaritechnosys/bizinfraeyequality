<?php

class Locations_Record_Model extends Vtiger_Record_Model
{

    /**
     * Function to get the Display Name for the record
     * @return <String> - Entity Display Name for the record
     */
    public function getDisplayName()
    {
        return Vtiger_Util_Helper::getRecordName($this->getId());
    }

    /**
     * Function to get URL for Convert FAQ
     * @return <String>
     */
    public function getConvertFAQUrl()
    {
        return "index.php?module=" . $this->getModuleName() . "&action=ConvertFAQ&record=" . $this->getId();
    }

    public function getImageDetails()
    {
        global $site_URL;
        $db = PearDatabase::getInstance();
        $imageDetails = array();
        $recordId = $this->getId();

        if ($recordId) {
            $sql = "SELECT * FROM `vtiger_locations` Where locationsid = ?";
            $result = $db->pquery($sql, array($recordId));
            $count = $db->num_rows($result);

            for ($i = 0; $i < $count; $i++) {
                $imageId = $db->query_result($result, $i, 'locationsid');
                $imagePathList_quary = $db->query_result($result, $i, 'qr_code');
                $imagePathList2 = explode('qrcode/', $imagePathList_quary);
                $imagePathList[] = $imagePathList2[0];
                $storedname[] = $imagePathList2[1];
                $imageName = $imagePathList2[1];
                $fieldName[] = 'qr_code';
                $url = $site_URL . 'storage/qrcode/' . $imageName;
                $imageOriginalNamesList[] = urlencode(decode_html($imageName));
                $imageNamesList[] = $imageName;
                $imageUrlsList[] = $url;
            }

            if (is_array($imageOriginalNamesList)) {
                $countOfImages = count($imageOriginalNamesList);
                for ($j = 0; $j < $countOfImages; $j++) {
                    $imageDetails[] = array(
                        'id' => $imageId[$j],
                        'orgname' => $imageOriginalNamesList[$j],
                        //'path' => $imagePathList[$j] . $imageIdsList[$j],
                        //'location' => $imagePathList[$j] . $imageIdsList[$j] . '_' . $storedname[$j],
                        'location' => $imagePathList[$j],
                        'name' => $imageNamesList[$j],
                        'url' => $imageUrlsList[$j],
                        'field' => $fieldName[$j],
                        'fieldNameFromDB' => $fieldName[$j]
                        //'descriptionOffield' => $descriptionOffield[$j]
                    );
                }
            }
        }
        // echo "<pre>";
        // print_r($imageDetails);
        // exit;
        return $imageDetails;
    }

    /**
     * Function to get Comments List of this Record
     * @return <String>
     */
    public function getCommentsList()
    {
        $db = PearDatabase::getInstance();
        $commentsList = array();

        $result = $db->pquery("SELECT commentcontent AS comments FROM vtiger_modcomments WHERE related_to = ?", array($this->getId()));
        $numOfRows = $db->num_rows($result);

        for ($i = 0; $i < $numOfRows; $i++) {
            array_push($commentsList, $db->query_result($result, $i, 'comments'));
        }

        return $commentsList;
    }
}
