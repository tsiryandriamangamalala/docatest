<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class UpdateProductDto
{

    #[Assert\Length(max: 255)]
    public ?string $name = null;

    #[Assert\Length(max: 255)]
    public ?string $sku = null;

    #[Assert\PositiveOrZero]
    public ?float $price = null;

}