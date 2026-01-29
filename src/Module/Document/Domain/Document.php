<?php

namespace SDG\Module\Document\Domain;

use SDG\Module\Document\Infrastructure\IDocument;

abstract class Document implements IDocument{

    

    public function __construct(
    public string $documentNumber = "",
    public string $customerNumber = "",
    public string $dateCreate = ""
    )
    {
        
    }

    abstract public function addItem(DocumentItem $item):void;
   

}