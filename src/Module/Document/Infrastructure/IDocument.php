<?php

namespace SDG\Module\Document\Infrastructure;

use SDG\Module\Document\Domain\DocumentItem;

interface IDocument{
    public function addItem(DocumentItem $item):void;
    public function all();
     public function getItems(): array;
}