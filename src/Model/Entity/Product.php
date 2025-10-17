<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Product extends Entity
{
    protected array $_accessible = [
        'name' => true,
        'quantity' => true,
        'price' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
    ];
}