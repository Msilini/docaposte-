<?php

namespace App\Service;

class SkuGenerator
{
    public function generate(string $productName): string
    {
        // Prend les 4 premiers caractères du nom du produit, en majuscules
        $prefix = strtoupper(substr($productName, 0, 4));

        // Génère une chaîne aléatoire hexadécimale de 6 caractères
        $random = bin2hex(random_bytes(3));

        // Assemble le SKU final
        return sprintf('PROD-%s-%s', $prefix, $random);
    }
}

 ?>