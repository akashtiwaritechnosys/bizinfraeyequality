<?php

class Mobile_WS_generateInvoice extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $source_module = $request->get("source_module");
        $GeneratePDF = PDFMaker_checkGenerate_Model::getInstance();
        $GeneratePDF->set("source_module", $source_module);

        $generate_type = "inline";
        if ($request->has("generate_type")) {
            $generate_type = $request->get("generate_type");
        }
        $GeneratePDF->set("generate_type", $generate_type);
        header('Content-Type: application/octet-stream');
        $GeneratePDF->generateMobile($request);
    }

}
