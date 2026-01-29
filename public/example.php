<?php

require __DIR__ . '/../autoload.php';

use SDG\Application\PdfGenerator;
use SDG\Domain\Customer\Customer;
use SDG\Domain\Supplier\Supplier;


use SDG\Module\Delivery\Domain\Delivery;
use SDG\Module\Delivery\Domain\DeliveryItem;
use SDG\Module\Delivery\Application\DeliveryPdf;



use SDG\Module\Invoice\Domain\Invoice;
use SDG\Module\Invoice\Domain\InvoiceItem;
use SDG\Module\Invoice\Domain\InvoiceSummaryItem;
use SDG\Module\Invoice\Application\InvoicePdf;


if (!isset($_GET['lang'])) {
    echo "Language is not set";
}

if (!isset($_GET['f'])) {
    echo "Document type is not set";
}

// Customer data - for both types of documents
$customer = new Customer(
    "ABC Tech s.r.o.",
    "Pribinova 12",
    "Bratislava",
    "81109",
    "SK",
    "34411037",
    "2020111111",
    "SK2020111111",
    "SK010000111111",
    "Ján Novák",
    "fakturacia@abctech.sk",
    "+421911111111",

    // Delivery address - if you need
    "ABC Tech s.r.o. – sklad",
    "Panónska cesta 45",
    "Bratislava",
    "85104",
    "SK"
);


//Supplier data - for both types of documents
$supplier = new Supplier(
    "Solutions Slovakia s.r.o.",
    "Mlynské nivy 16",
    "Bratislava",
    "82109",
    "SK",
    "94411037",
    "2020222111",
    "SK2020222111",
    "SK010000112221",
    "Peter Kováč",
    "info@itsolutions.sk",
    "+421922222222",
    ".\img\logo.png",
);

/** INVOICE */

// Invoice data
$invoice = new Invoice(
    "2026-02-15",
    "Platba prevodom",
    "20260042",
    "K014",
    "2026-03-01"
);


// Invoice items
$invoice->addItem(new InvoiceItem(1001, "Notebook Lenovo ThinkPad", "KS", 1, 20, 850, 850, 1020));
$invoice->addItem(new InvoiceItem(1002, "Externý monitor 27\"", "KS", 2, 20, 220, 440, 528));
$invoice->addItem(new InvoiceItem(1003, "USB-C dokovacia stanica", "KS", 1, 20, 180, 180, 216));
$invoice->addItem(new InvoiceItem(1004, "Bezdrôtová klávesnica", "KS", 1, 20, 45, 45, 54));
$invoice->addItem(new InvoiceItem(1005, "Inštalácia a konfigurácia", "HOD", 3, 20, 35, 105, 126));


// Summary need translating on your side
switch ($_GET['lang']) {
    case "SK":
        $invoice->addSummaryItem(new InvoiceSummaryItem("Celkom bez DPH", "1573.00", "EUR"));
        $invoice->addSummaryItem(new InvoiceSummaryItem("DPH (20%)", "314.60", "EUR"));
        $invoice->addSummaryItem(new InvoiceSummaryItem("Spolu na úhradu", "1887.60", "EUR"));
        break;
    case "EN":
        $invoice->addSummaryItem(new InvoiceSummaryItem("Total excl. VAT", "1573.00", "EUR"));
        $invoice->addSummaryItem(new InvoiceSummaryItem("VAT (20%)", "314.60", "EUR"));
        $invoice->addSummaryItem(new InvoiceSummaryItem("Total to pay", "1887.60", "EUR"));
        break;
    case "CZ":
        $invoice->addSummaryItem(new InvoiceSummaryItem("Celkem bez DPH", "1573.00", "EUR"));
        $invoice->addSummaryItem(new InvoiceSummaryItem("DPH (20%)", "314.60", "EUR"));
        $invoice->addSummaryItem(new InvoiceSummaryItem("Celkem k úhradě", "1887.60", "EUR"));


        break;
    case "DE":
        $invoice->addSummaryItem(new InvoiceSummaryItem("Gesamt ohne MwSt.", "1573.00", "EUR"));
        $invoice->addSummaryItem(new InvoiceSummaryItem("MwSt. (20%)", "314.60", "EUR"));
        $invoice->addSummaryItem(new InvoiceSummaryItem("Zu zahlender Gesamtbetrag", "1887.60", "EUR"));

        break;
    default:
        echo "";
}






/** DELIVERY NOTE */

//Delivery data
$delivery = new Delivery(
    "32600017",
    "K014",
    "2026-01-22",
    "Bratislava – sklad Petržalka"
);


//Delivery items
$delivery->addItem(new DeliveryItem(2001, "Notebook Lenovo ThinkPad", "KS", 2, 850));
$delivery->addItem(new DeliveryItem(2002, "Externý monitor 27\"", "KS", 4, 220));
$delivery->addItem(new DeliveryItem(2003, "USB-C dokovacia stanica", "KS", 2, 180));
$delivery->addItem(new DeliveryItem(2004, "Bezdrôtová klávesnica", "KS", 4, 45));
$delivery->addItem(new DeliveryItem(2005, "Myš Logitech MX Master", "KS", 3, 95));







switch ($_GET['f']) { 
    case "invoice":
        $pdf = new InvoicePdf($_GET['lang'], $customer, $supplier, $invoice);
        $generator = new PdfGenerator();
        $generator->generatePDF($pdf, "invoice.pdf");
        break;
    case "delivery":
        $pdf = new DeliveryPdf($_GET['lang'], $customer, $supplier, $delivery);
        $generator = new PdfGenerator();
        $generator->generatePDF($pdf, "delivery.pdf");
        break;
    default:
        echo "";
}











?>


</body>

</html>