<?php

namespace SDG\Module\Invoice\Domain;

use SDG\Module\Document\Domain\Document;
use SDG\Module\Document\Domain\DocumentItem;
use SDG\Module\Invoice\Domain\InvoiceSummary;
use SDG\Module\Invoice\Domain\InvoiceSummaryItem;

class Invoice extends Document
{
    public InvoiceItems $items;
    public InvoiceSummary $summary;

    public function __construct(
        public string $dateDue = "",
        public string $payMethod = "",
        public string $documentNumber = "",
    public string $customerNumber = "",
    public string $dateCreate = ""

    ) {
        parent::__construct($documentNumber,$customerNumber,$dateCreate);
        $this->items = new InvoiceItems;
        $this->summary = new InvoiceSummary;
    }

      /** @param InvoiceItem $item */
    public function addItem(DocumentItem $item): void
    {

        array_push($this->items->items, $item);
    }

    
/**
 * Table with summary after last item.
 */
    public function addSummaryItem(InvoiceSummaryItem $item): void
    {

        array_push($this->summary->items, $item);
    }

    /**
     * @return InvoiceSummaryItem[]
     */
        public function getSummaryItems(): array
    {
        return $this->summary->items; 
    }

      public function getItems(): array
    {
        return $this->items->items; 
    }

    public function all()
    {
        return $this->items;
    }
}
