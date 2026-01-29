<?php

namespace SDG\Module\Delivery\Domain;

use SDG\Module\Document\Domain\DocumentItem;

class DeliveryItem extends DocumentItem
{


    public function __construct(
        public string $itemNumber = "",
        public string $itemName = "",
        public string $itemUnit = "",
        public string $itemQuantity = "",
    ) {


    }
}
