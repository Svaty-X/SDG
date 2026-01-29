<?php

namespace SDG\Module\Invoice\Domain;

class InvoiceSummaryItem
{

/**
 * Summary item
 *
 * @param float $sumName - not translated 
 */
    public function __construct(
        public string $sumName = "",
        public float $sumValue = 0,
        public string $sumCurrency = ""
    ) {}
}
