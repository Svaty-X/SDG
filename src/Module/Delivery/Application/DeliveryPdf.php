<?php

namespace SDG\Module\Delivery\Application;

use SDG\Shared\Pdf\BasePdf;
use SDG\Module\Delivery\Domain;
use SDG\Shared\Pdf\Config;
use SDG\Module\Delivery\Application\DeliveryConfig;
use SDG\Module\Delivery\Domain\Delivery;
use SDG\Module\Document\Domain\Document;


class DeliveryPdf extends BasePdf
{

private $companyXPos  = Config::DEFAULT_MARGIN+2;
    private Delivery $delivery;

    public function Header(): void
    {
        /** @var Delivery $document */ // Riešenie pretypovania I. -> Teraz IDE aj runtime vie, že je delivery! - ak to nepoužijem IDE vypíše chybu
        $this->delivery = $this->document;
        if ($this->supplier->imagePath){
        $this->Image($this->supplier->imagePath, config::DEFAULT_MARGIN + 2, config::DEFAULT_MARGIN + 2, 0, 30);
        $this->companyXPos = Config::COMPANY_INFO_LEFT;
        }
        $this->SetFontSize(Config::FONT_SIZE_DOCUMENTID);
        $this->Cell(0, 5, DELIVERYNOTE[$this->language]." " . $this->delivery->documentNumber, 0, 1, "R");
        $this->SetFontSize(Config::FONT_SIZE_DEFAULT);
        $this->Cell(0, 4, ISSUEDATE[$this->language].": "  .   date_create($this->delivery->dateCreate)->format(DATEFORMAT[$this->language]), 0, 1, "R");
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
        $this->Cell(100, 4, COMPANYTAXID[$this->language].": "  . $this->customer->ICO, 0, 1, "L");
        $this->SetX($this->companyXPos);
        $this->Cell(100, 4, COMPANYVATID[$this->language].": "  . $this->customer->ICO, 0, 1, "L");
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
        $this->Text(DeliveryConfig::POSITION_ITEMNUMBER, $y, ID[$this->language], 0, 1);
        $this->Text(DeliveryConfig::POSITION_ITEMNAME, $y, DESCRIPTION[$this->language], 0, 1);
        $this->Text(DeliveryConfig::POSITION_ITEMQUANTITY, $y, QUANTITY[$this->language], 0, 1);

        $this->SetFont(Config::FONT_FAMILY_DEFAULT, "");

        foreach ($this->document->getItems() as $item) {
            $y = $y + Config::DEFAULT_SPACE;
            $y = $this->KontrolaZalomenia($y);

            $this->Text(DeliveryConfig::POSITION_ITEMNUMBER, $y, $item->itemNumber, 0, 1);
            $this->Text(DeliveryConfig::POSITION_ITEMNAME, $y, $item->itemName, 0, 1);
            $this->Text(DeliveryConfig::POSITION_ITEMQUANTITY, $y, number_format($item->itemQuantity, 2,DECIMALSEPARATOR[$this->language],THOUSANDSSEPARATOR[$this->language]) . " " . $item->itemUnit, 0, 1);
        }
    }
}
