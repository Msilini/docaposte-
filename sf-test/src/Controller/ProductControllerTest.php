<?php 

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Uid\Uuid;

class ProductControllerTest extends WebTestCase
{
    public function testCreateProductSuccess(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api/products', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([
            'name' => 'Test Product',
            'price' => 199.99
        ]));

        $this->assertResponseStatusCodeSame(201);
        $this->assertJson($client->getResponse()->getContent());
    }

    public function testCreateProductInvalidInput(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api/products', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([
            'name' => '',
            'price' => -10
        ]));

        $this->assertResponseStatusCodeSame(400);
    }

    public function testGetProductNotFound(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/products/' . Uuid::v4());

        $this->assertResponseStatusCodeSame(404);
    }

    public function testUpdateProductSuccess(): void
    {
        $client = static::createClient();

        // Crée un produit d'abord
        $client->request('POST', '/api/products', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([
            'name' => 'Initial Product',
            'price' => 100.00
        ]));

        $responseData = json_decode($client->getResponse()->getContent(), true);
        $id = $responseData['id'];

        // Met à jour le produit
        $client->request('PUT', "/api/products/$id", [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([
            'name' => 'Updated Product',
            'price' => 150.00
        ]));

        $this->assertResponseStatusCodeSame(200);
        $this->assertStringContainsString('Updated Product', $client->getResponse()->getContent());
    }

    public function testUpdateProductNotFound(): void
    {
        $client = static::createClient();
        $client->request('PUT', '/api/products/' . Uuid::v4(), [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([
            'name' => 'Ghost Product',
            'price' => 123.45
        ]));

        $this->assertResponseStatusCodeSame(404);
    }
}
?>