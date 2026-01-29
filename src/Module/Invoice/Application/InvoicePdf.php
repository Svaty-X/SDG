<?php

namespace SDG\Module\Invoice\Application;

use SDG\Domain\Customer\Customer;
use SDG\Shared\Pdf\BasePdf;
use SDG\Module\Invoice\Domain\Invoice;
use SDG\Domain\Supplier\Supplier;
use SDG\Module\Document\Domain\Document;
use SDG\Module\Invoice\Application\InvoiceConfig;
use SDG\Shared\Pdf\Config;
use SDG\Module\Invoice\Domain\InvoiceSummaryItem;


class InvoicePdf extends BasePdf{
  
 private $companyXPos  = Config::DEFAULT_MARGIN+2;
 private Invoice $invoice;
     
  /** @param Invoice $document */
 public function __construct(string $language, Customer $customer, Supplier $supplier, Document $document)
    {
       
        parent::__construct($language,$customer, $supplier, $document);
    }
  


    public function Header(): void
    {
  
       // /** @var Invoice $document */ // Riešenie pretypovania I. -> Teraz IDE aj runtime vie, že je invoice! - ak to nepoužijem IDE vypíše chybu
        $this->invoice = $this->document;
        if ($this->supplier->imagePath){
        $this->Image($this->supplier->imagePath, config::DEFAULT_MARGIN + 2, config::DEFAULT_MARGIN + 2, 0, 30);
        $this->companyXPos = Config::COMPANY_INFO_LEFT;
        }
        $this->SetFontSize(Config::FONT_SIZE_DOCUMENTID);
        $this->Cell(0, 5, INVOICE[$this->language]." " . $this->invoice->documentNumber, 0, 1, "R");
        $this->SetFontSize(Config::FONT_SIZE_DEFAULT);
        $this->Cell(0, 4, DUEDATE[$this->language].": "  . date_create($this->invoice->dateDue)->format(DATEFORMAT[$this->language]), 0, 1, "R");
        $this->Cell(0, 4, PAYMENT[$this->language].": " . $this->invoice->payMethod, 0, 1, "R");
        $this->Cell(0, 4, ISSUEDATE[$this->language].": "  .  date_create($this->invoice->dateCreate)->format(DATEFORMAT[$this->language]), 0, 1, "R");
        $this->Line($this->margin, 50, $this->GetPageWidth() - $this->margin, 50);

        
        $this->SetY(Config::DEFAULT_MARGIN+1);
        $this->SetFont(Config::FONT_FAMILY_DEFAULT, "b",12);
        $this->SetX($this->companyXPos);
        $this->Cell(100, 5, $this->supplier->name.":", 0, 1, "L");
        $this->SetFont(Config::FONT_FAMILY_DEFAULT, "",Config::FONT_SIZE_DEFAULT);
        $this->SetFont(Config::FONT_FAMILY_DEFAULT, "");
  

        $this->SetX($this->companyXPos); 
        $this->Cell(100, 4, STREET[$this->language].": "  . $this->supplier->street, 0, 1, "L");
        $this->SetX($this->companyXPos);
        $this->Cell(100, 4, CITY[$this->language].": "  . $this->supplier->postalCode." ".$this->supplier->city, 0, 1, "L");
        $this->SetX($this->companyXPos);
        $this->Cell(100, 4, COUNTRY[$this->language].": "  . $this->supplier->country, 0, 1, "L");

        $this->SetX($this->companyXPos);
        $this->Cell(100, 4, COMPANYID[$this->language].": "  . $this->supplier->ICO, 0, 1, "L");
        $this->SetX($this->companyXPos);
        $this->Cell(100, 4, COMPANYTAXID[$this->language].": "  . $this->customer->DIC, 0, 1, "L");
        $this->SetX($this->companyXPos);
        $this->Cell(100, 4, COMPANYVATID[$this->language].": "  . $this->customer->ICDPH, 0, 1, "L");
        $this->SetY(51);

        $this->SetX($this->t1pos);
        $this->SetFont(Config::FONT_FAMILY_DEFAULT, "b");
        $this->Cell($this->customerWidth, 4, CUSTOMER[$this->language].": " , 0, 1, "L");
        $this->SetFont(Config::FONT_FAMILY_DEFAULT, "");
        $this->SetX($this->t1pos);
        $this->Cell($this->customerWidth, 4,  $this->customer->name, 0, 1, "L");
        $this->SetX($this->t1pos);
        $this->Cell($this->customerWidth, 4, COMPANYID[$this->language].": "  . $this->supplier->ICO, 0, 1, "L");
        $this->SetX($this->t1pos);
        $this->Cell($this->customerWidth, 4, COMPANYTAXID[$this->language].": "  . $this->customer->DIC, 0, 1, "L");
        $this->SetX($this->t1pos);
        $this->Cell($this->customerWidth, 4, COMPANYVATID[$this->language].": " . $this->customer->ICDPH, 0, 1, "L");





        $this->SetY(51);
        $this->SetX($this->t2pos);
        $this->SetFont(Config::FONT_FAMILY_DEFAULT, "b");
        $this->Cell($this->customerWidth, 4, ADDRESS[$this->language].": " , 0, 1, "L");
        $this->SetFont(Config::FONT_FAMILY_DEFAULT, "");
        $this->SetX($this->t2pos);
        $this->Cell($this->customerWidth, 4, STREET[$this->language].": " . $this->customer->street, 0, 1, "L");
        $this->SetX($this->t2pos);
        $this->Cell($this->customerWidth, 4, CITY[$this->language].": "  . $this->supplier->postalCode . " " . $this->supplier->city, 0, 1, "L");
        $this->SetX($this->t2pos);
        $this->Cell($this->customerWidth, 4, COUNTRY[$this->language].": "  . $this->customer->country, 0, 1, "L");


        if ($this->deliveryIsSet) {

            $this->SetY(51);
            $this->SetX($this->t3pos);
            $this->SetFont(Config::FONT_FAMILY_DEFAULT, "b");
            $this->Cell($this->customerWidth - 4, 4, DELIVERYADDRESS[$this->language]." " , 0, 1, "L");
            $this->SetFont(Config::FONT_FAMILY_DEFAULT, "");
            $this->SetX($this->t3pos);
            $this->Cell($this->customerWidth - 4, 4, $this->customer->deliveryName, 0, 1, "L");
            $this->SetX($this->t3pos);
            $this->Cell($this->customerWidth - 4, 4, STREET[$this->language].": " . $this->customer->deliveryStreet, 0, 1, "L");
            $this->SetX($this->t3pos);
            $this->Cell($this->customerWidth - 4, 4, CITY[$this->language].": "  . $this->customer->deliveryPostalCode . " " . $this->customer->deliveryCity, 0, 1, "L");
            $this->SetX($this->t3pos);
            $this->Cell($this->customerWidth - 4, 4, COUNTRY[$this->language].": "  . $this->customer->deliveryCountry, 0, 1, "L");
        }
        $this->Line($this->margin, Config::START_POSITION, $this->GetPageWidth() - $this->margin, Config::START_POSITION);
    }

    public function generate(): void
    {
        $this->AliasNbPages();
        $this->AddPage();
        $y = Config::START_POSITION;
        $y = $y + Config::DEFAULT_SPACE;
        $this->SetFont(Config::FONT_FAMILY_DEFAULT, "b");
        $this->Text(InvoiceConfig::POSITION_ITEMNUMBER, $y, ID[$this->language]." " , 0, 1);
        $this->Text(InvoiceConfig::POSITION_ITEMNAME, $y, DESCRIPTION[$this->language]." " , 0, 1);
        $this->Text(InvoiceConfig::POSITION_ITEMQUANTITY, $y, QUANTITY[$this->language]." " , 0, 1);
        $this->Text(InvoiceConfig::POSITION_ITEMPRICE, $y, UNITPRICE[$this->language]." " , 0, 1);
        $this->Text(InvoiceConfig::POSITION_ITEMQUANTITYPRICE, $y, TOTALPRICE[$this->language]." " , 0, 1);
        $this->Text(InvoiceConfig::POSITION_ITEMTAX, $y, TAX[$this->language]." " , 0, 1);
        $this->Text(InvoiceConfig::POSITION_ITEMPRICETOTAL, $y, TOTALPRICEWITHTAX[$this->language]." " , 0, 1);
        $this->SetFont(Config::FONT_FAMILY_DEFAULT, "");

        /** @var InvoiceItem $item */
        foreach ($this->document->getItems() as $item) {
             $y = $y + Config::DEFAULT_SPACE;
            $y = $this->KontrolaZalomenia($y);

            $this->Text(InvoiceConfig::POSITION_ITEMNUMBER, $y, $item->itemNumber, 0, 1);
            $this->Text(InvoiceConfig::POSITION_ITEMNAME, $y, $item->itemName, 0, 1);
            $this->Text(InvoiceConfig::POSITION_ITEMQUANTITY, $y, number_format($item->itemQuantity, 2,DECIMALSEPARATOR[$this->language],THOUSANDSSEPARATOR[$this->language]) . " " . $item->itemUnit, 0, 1);
            $this->Text(InvoiceConfig::POSITION_ITEMPRICE, $y, number_format($item->itemPriceWithoutTax, 2,DECIMALSEPARATOR[$this->language],THOUSANDSSEPARATOR[$this->language]), 0, 1);
            $this->Text(InvoiceConfig::POSITION_ITEMQUANTITYPRICE, $y, number_format($item->totalPriceWithoutTax, 2,DECIMALSEPARATOR[$this->language],THOUSANDSSEPARATOR[$this->language]), 0, 1);
            $this->Text(InvoiceConfig::POSITION_ITEMTAX, $y, number_format($item->taxPercent, 2,DECIMALSEPARATOR[$this->language],THOUSANDSSEPARATOR[$this->language]), 0, 1);
            $this->Text(InvoiceConfig::POSITION_ITEMPRICETOTAL, $y, number_format($item->totalPrice, 2,DECIMALSEPARATOR[$this->language],THOUSANDSSEPARATOR[$this->language]), 0, 1);

           
        }

       $checkEnd = count($this->invoice->getSummaryItems()) * ($this->FontSize+Config::DEFAULT_SPACE);

       if (($this->GetPageHeight() - $y) < $checkEnd){
        $y= Config::START_POSITION;
        $this->AddPage();
       }
  
     /** @var InvoiceSummaryItem $item */

        foreach ($this->invoice->getSummaryItems() as $item) {
            $y = $y +  Config::DEFAULT_SPACE;
            $this->SetFont(Config::FONT_FAMILY_DEFAULT, "b");
            $this->Text(InvoiceConfig::POSITION_ITEMTAX, $y, $item->sumName, 0, 1);
            $this->Text(InvoiceConfig::POSITION_ITEMPRICETOTAL, $y, number_format($item->sumValue, 2,DECIMALSEPARATOR[$this->language],THOUSANDSSEPARATOR[$this->language]), 0, 1);
            $this->Text(InvoiceConfig::POSITION_ITEMQUANTITYPRICE, $y, $item->sumCurrency, 0, 1);
            $this->SetFont(Config::FONT_FAMILY_DEFAULT, "");

            
           // $this->Text(InvoiceConfig::POSITION_ITEMPRICETOTAL, $y, number_format($item->itemPriceTotal, 2), 0, 1);
        }



    }
}
