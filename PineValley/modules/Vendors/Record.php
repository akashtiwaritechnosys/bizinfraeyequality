
<?php

class QRCode_Record_Model extends Vtiger_Record_Model {

    /**
     * Function to get the Display Name for the record
     * @return <String> - Entity Display Name for the record
     */
    public function getDisplayName() {
        return Vtiger_Util_Helper::getRecordName($this->getId());
    }

    /**
     * Function to get URL for Convert FAQ
     * @return <String>
     */
    public function getConvertFAQUrl() {
        return "index.php?module=" . $this->getModuleName() . "&action=ConvertFAQ&record=" . $this->getId();
    }

    /**
     * Function to get details of images uploaded for the record
     * @return <Array> - Image details
     */
    public function getImageDetails() {
        global $site_URL;
        $db = PearDatabase::getInstance();
        $imageDetails = array();
        $recordId = $this->getId();

        if ($recordId) {
            $sql = "SELECT vtiger_attachments.*, vtiger_crmentity.setype 
                    FROM vtiger_attachments
                    INNER JOIN vtiger_seattachmentsrel ON vtiger_seattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid
                    INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_attachments.attachmentsid
                    WHERE vtiger_crmentity.setype IN ('QRCode Attachment', 'QRCode Image') 
                    AND vtiger_seattachmentsrel.crmid = ?";
            $result = $db->pquery($sql, array($recordId));
            $count = $db->num_rows($result);

            for ($i = 0; $i < $count; $i++) {
                $imageId = $db->query_result($result, $i, 'attachmentsid');
                $imageName = $db->query_result($result, $i, 'name');
                $storedName = $db->query_result($result, $i, 'storedname');
                $imagePath = $db->query_result($result, $i, 'path');
                $url = \Vtiger_Functions::getFilePublicURL($imageId, $imageName);

                $imageDetails[] = array(
                    'id' => $imageId,
                    'name' => $imageName,
                    'storedname' => $storedName,
                    'path' => $imagePath,
                    'url' => $url,
                );
            }
        }

        return $imageDetails;
    }

    public function getCommentsList() {
        $db = PearDatabase::getInstance();
        $commentsList = array();

        $result = $db->pquery(
            "SELECT commentcontent AS comments FROM vtiger_modcomments WHERE related_to = ?",
            array($this->getId())
        );
        $numOfRows = $db->num_rows($result);

        for ($i = 0; $i < $numOfRows; $i++) {
            $commentsList[] = $db->query_result($result, $i, 'comments');
        }

        return $commentsList;
    }
}
