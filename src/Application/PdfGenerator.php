<?php

namespace SDG\Application;

use SDG\Domain\Customer\Customer;
use SDG\Domain\Supplier\Supplier;
use SDG\Module\Pdf;
use SDG\Module\Pdf\InvoicePdf;
use SDG\Shared\Pdf\IPdfDocument;

class PdfGenerator{

    public function generatePDF(
        IPdfDocument $document,
        string $filename
    ):void{
        $document->generate();
        $document->save($filename);
    }

}

