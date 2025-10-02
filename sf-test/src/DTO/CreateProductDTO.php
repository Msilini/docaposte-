<?php
namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class CreateProductDTO
{
    #[Assert\NotBlank(message: "Le nom du produit est obligatoire.")]
    #[Assert\Length(max: 255)]
    public string $name;

    #[Assert\NotBlank(message: "Le prix est obligatoire.")]
    #[Assert\Type(type: 'float', message: "Le prix doit être un nombre décimal.")]
    #[Assert\GreaterThan(value: 0, message: "Le prix doit être supérieur à zéro.")]
    public float $price;
}

?>
