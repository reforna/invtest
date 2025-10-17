<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class ProductsFixture extends TestFixture
{
    public string $table = 'products';

    public array $fields = [
        'id' => ['type' => 'integer', 'autoIncrement' => true],
        'name' => ['type' => 'string', 'length' => 50, 'null' => false],
        'quantity' => ['type' => 'integer', 'null' => false, 'default' => 0],
        'price' => ['type' => 'decimal', 'length' => 10, 'precision' => 2, 'null' => false],
        'status' => [
            'type' => 'string',
            'length' => 20,
            'null' => false,
            'default' => 'in stock'
        ],
        'deleted' => ['type' => 'boolean', 'null' => false, 'default' => false],
        'created' => 'datetime',
        'modified' => 'datetime',
        '_constraints' => [
            'primary' => ['type' => 'primary', 'columns' => ['id']],
            'unique_name' => ['type' => 'unique', 'columns' => ['name']]
        ],
    ];

    public array $records = [
        [
            'id' => 1,
            'name' => 'Sample Product',
            'quantity' => 50,
            'price' => 19.99,
            'status' => 'in stock',
            'deleted' => false,
            'created' => '2024-01-01 00:00:00',
            'modified' => '2024-01-01 00:00:00',
        ],
    ];
}