<?php

namespace App\Tests\Service\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Uid\Uuid;

class ProductControllerTest extends WebTestCase
{

    /**
     * Test successful creation of a product via POST /api/products
     */
    public function testCreateProductSuccess()
    {
        $client = static::createClient();

        $client->request('POST', '/api/products', [], [], [
            'CONTENT_TYPE' => 'application/json'
        ], json_encode([
            'name' => 'Test Product',
            'price' => 199.99
        ]));

        $this->assertResponseStatusCodeSame(201); // Expect 201 Created
        $this->assertJson($client->getResponse()->getContent()); // Response should be JSON
    }

    /**
     * Test validation failure when input is invalid
     */
    public function testCreateProductInvalidInput()
    {
        $client = static::createClient();

        $client->request('POST', '/api/products', [], [], [
            'CONTENT_TYPE' => 'application/json'
        ], json_encode([
            'name' => '', // Invalid: name is blank
            'price' => -10 // Invalid: price is negative
        ]));

        $this->assertResponseStatusCodeSame(400); // Expect 400 Bad Request
    }

    /**
     * Test GET /api/products/{id} with a non-existent UUID
     */
    public function testGetProductNotFound()
    {
        $client = static::createClient();

        $client->request('GET', '/api/products/' . Uuid::v4());

        $this->assertResponseStatusCodeSame(404); // Expect 404 Not Found
    }

    /**
     * Test PUT /api/products/{id} with a non-existent UUID
     */
    public function testUpdateProductNotFound()
    {
        $client = static::createClient();

        $client->request('PUT', '/api/products/' . Uuid::v4(), [], [], [
            'CONTENT_TYPE' => 'application/json'
        ], json_encode([
            'price' => 99.99
        ]));

        $this->assertResponseStatusCodeSame(404); // Expect 404 Not Found
    }

}