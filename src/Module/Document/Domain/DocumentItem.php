<?php

namespace SDG\Module\Document\Domain;

abstract class DocumentItem{


    public function __construct(
    public string $itemNumber = "",
    public string $itemName = "",
    public string $itemUnit = "",
    public string $itemQuantity = ""
    )
    {
    
    }
    
    

}