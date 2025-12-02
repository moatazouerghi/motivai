<?php

namespace App\DTO;

class GenerateLetterDTO
{
    public function __construct(
        public string $jobOfferText,
        public string $cvText,
        public ?string $tone = null,
        public ?string $length = null,
        public ?string $letterType = null,
    ) {}
}
