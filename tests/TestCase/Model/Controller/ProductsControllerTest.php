<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

class ProductsControllerTest extends TestCase
{
    use IntegrationTestTrait;

    protected array $fixtures = ['app.Products'];

    public function testIndex()
    {
        $this->get('/products');
        $this->assertResponseOk();
        $this->assertResponseContains('Products');
    }

    public function testAdd()
    {
        $data = [
            'name' => 'Unit Test Product',
            'quantity' => 20,
            'price' => 15.99
        ];

        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/products/add', $data);

        $this->assertResponseSuccess();
        $this->assertRedirectContains('/products');
    }

    public function testSoftDelete()
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();

        $this->post('/products/delete/1');
        $this->assertRedirectContains('/products');
    }
}