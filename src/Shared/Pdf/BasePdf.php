<?php

namespace SDG\Shared\Pdf;

use SDG\Domain\Customer\Customer;
use SDG\Module\Document\Domain\Document;
use SDG\Domain\Supplier\Supplier;
use FPDF;
use SDG\Shared\Pdf\Config;

abstract class BasePdf extends \FPDF implements IPdfDocument
{

 
    abstract public function generate(): void;

    public int $customerWidth = 0;
    public bool $deliveryIsSet = false;

        protected int $margin = Config::DEFAULT_MARGIN;
        protected $t1pos = 0;
        protected $t2pos = 0;
        protected $t3pos = 0;

    public function __construct(
        protected string $language,
        protected Customer $customer,
        protected Supplier $supplier,
        protected Document $document,

    ) {
        $this->language = strtoupper($language);
        if (in_array($this->language,Config::$LANG_LIST) === false){
             throw new \InvalidArgumentException("Language is not set!");
        }
        parent::__construct();
        $this->AddFont(Config::FONT_FAMILY_DEFAULT, '');
        $this->SetFont(Config::FONT_FAMILY_DEFAULT, '', Config::FONT_SIZE_DEFAULT);
        $this->SetFillColor(255,80,80);

        $this->customerWidth = (($this->GetPageWidth() - (2*Config::DEFAULT_MARGIN)) / 3);

        if (($customer->deliveryCity) | ($customer->deliveryCountry) | ($customer->deliveryName) | ($customer->deliveryPostalCode) | ($customer->deliveryStreet)){
            $this->deliveryIsSet = true;
              $this->t1pos = Config::DEFAULT_MARGIN +1 ;
              $this->t2pos = $this->customerWidth + Config::DEFAULT_MARGIN + 2;
              $this->t3pos = (2 * $this->customerWidth) + Config::DEFAULT_MARGIN + 3;
        }else{
              $this->t1pos = Config::DEFAULT_MARGIN + ($this->customerWidth/2)-1;
              $this->t2pos = Config::DEFAULT_MARGIN + ($this->customerWidth/2*3)+1;
        }

        

    }

    public function Footer(){
        $this->AddFont(Config::FONT_FAMILY_DEFAULT, '');
        $this->SetY(-11);
        $this->SetFont(Config::FONT_FAMILY_DEFAULT, '', Config::FONT_SIZE_DEFAULT);
        $this->Cell(0, 10, PAGE[$this->language]." "  . $this->PageNo().'/{nb}', 0, 0, 'C');
        $this->Text($this->margin, $this->GetPageHeight()-5, $this->document->documentNumber);

        $this->Framing();
    }

    protected function KontrolaZalomenia(int $y){
          if ($y > $this->GetPageHeight()-20){ $this->AddPage(); $y=Config::START_POSITION+ Config::DEFAULT_SPACE;}
          return $y;
    }

    private function Framing(){
        
        $this->Line($this->margin ,$this->margin ,$this->margin ,$this->GetPageHeight()-$this->margin);
        $this->Line($this->margin ,$this->GetPageHeight()-$this->margin ,$this->GetPageWidth()-$this->margin ,$this->GetPageHeight()-$this->margin) ;
        $this->Line($this->GetPageWidth()-$this->margin  ,$this->GetPageHeight()-$this->margin ,$this->GetPageWidth()-$this->margin  ,$this->margin);
        $this->Line($this->margin ,$this->margin ,$this->GetPageWidth()-$this->margin ,$this->margin);

        
    }

    public function save(string $filename): void
    {
        $this->Output("I", $filename);
    }
}
