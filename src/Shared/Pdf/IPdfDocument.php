<?php

namespace SDG\Shared\Pdf;


interface IPdfDocument{
    public function generate():void;
    public function save(string $filename):void;

}