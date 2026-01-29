<?php

namespace SDG\Module\Delivery\Domain;

use SDG\Module\Document\Domain\Document;
use SDG\Module\Document\Domain\DocumentItem;
use SDG\Module\Delivery\Domain\DeliveryItems;


class Delivery extends Document
{
    public DeliveryItems $items;

    public function __construct(
        public string $documentNumber = "",
    public string $customerNumber = "",
    public string $dateCreate = "",
    public string $placeDelivery = "",

    ) {
        parent::__construct($documentNumber,$customerNumber,$dateCreate);
        $this->items = new DeliveryItems;
    }


    public function addItem(DocumentItem $item): void
    {

        array_push($this->items->items, $item);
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
