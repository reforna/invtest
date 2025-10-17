<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ProductsTable;
use Cake\TestSuite\TestCase;

class ProductsTableTest extends TestCase
{
    protected $Products;

    protected array $fixtures = ['app.Products'];

    public function setUp(): void
    {
        parent::setUp();
        $this->Products = $this->getTableLocator()->get('Products');
    }

    public function tearDown(): void
    {
        unset($this->Products);
        parent::tearDown();
    }

    public function testValidationDefault()
    {
        $product = $this->Products->newEntity([
            'name' => 'Valid Product',
            'quantity' => 5,
            'price' => 10.50,
        ]);

        $this->assertEmpty($product->getErrors());
    }

    public function testQuantityStatusAutoSet()
    {
        $product = $this->Products->newEntity([
            'name' => 'Test Auto Status',
            'quantity' => 0,
            'price' => 12.00,
        ]);
        $this->Products->save($product);
        $this->assertEquals('out of stock', $product->status);
    }

    public function testPromoPriceRule()
    {
        $product = $this->Products->newEntity([
            'name' => 'promo deal',
            'quantity' => 15,
            'price' => 80,
        ]);
        $this->assertNotEmpty($product->getErrors(), 'Promo price validation should fail if > 50');
    }
}