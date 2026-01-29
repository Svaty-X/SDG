<?php

namespace SDG\Module\Invoice\Domain;

use SDG\Module\Document\Domain\DocumentItem;

class InvoiceItem extends DocumentItem
{


    public function __construct(
        public string $itemNumber = "",
        public string $itemName = "",
        public string $itemUnit = "",
        public string $itemQuantity = "",
        public float $taxPercent = 0,
        public float $itemPriceWithoutTax = 0,
        public float $totalPriceWithoutTax = 0,
        public float $totalPrice = 0
    ) {


    }
}
