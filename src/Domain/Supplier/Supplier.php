<?php

namespace SDG\Domain\Supplier;


class Supplier{

    public function __construct(
        public string $name = "",
        public string $street = "",
        public string $city = "",
        public string $postalCode = "",
        public string $country = "",
        public string $ICO = "",
        public string $DIC = "",
        public string $ICDPH = "",
        public string $IBAN = "",
        public string $contactName = "",
        public string $contactMail = "",
        public string $contactPhone = "",
        public string $imagePath = ""
    )
    {
       
    }

}