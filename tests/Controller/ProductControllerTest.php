<?php

namespace App\Tests\Controller;

use App\Entity\Product;
use App\Enum\StatusType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ProductControllerTest extends WebTestCase
{
    private EntityManagerInterface $em;
    private KernelBrowser $client;

    protected function setUp(): void
    {
        self::ensureKernelShutdown();
        $this->client = static::createClient();
        $this->em = static::getContainer()->get(EntityManagerInterface::class);
    }

    public function testCreateProduct(): void
    {
        $this->client->request(
            'POST',
            '/api/products',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(
                [
                    'name' => 'Test product',
                    'price' => 100,
                    'status' => StatusType::ACTIVE,
                ],
                JSON_THROW_ON_ERROR
            )
        );

        self::assertResponseIsSuccessful();
    }

    public function testCreateProductValidationError(): void
    {
        $this->client->request(
            'POST',
            '/api/products',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(
                [
                    'name' => '',
                    'price' => -100,
                ],
                JSON_THROW_ON_ERROR
            )
        );

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);

        $data = json_decode($this->client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);

        self::assertArrayHasKey('name', $data);
        self::assertArrayHasKey('price', $data);
        self::assertArrayHasKey('status', $data);
    }

    public function testGetProductById(): void
    {
        $product = $this->createProductInDb();

        $this->client->request('GET', '/api/products/' . $product->getId());

        self::assertResponseIsSuccessful();

        $data = json_decode($this->client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);

        self::assertSame($product->getId(), $data['id']);
        self::assertSame('Test product', $data['name']);
    }

    public function testUpdateProduct(): void
    {
        $product = $this->createProductInDb();

        $this->client->request(
            'PATCH',
            '/api/products/' . $product->getId(),
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(
                [
                    'name' => 'Updated name',
                    'price' => 100,
                    'status' => StatusType::INACTIVE,
                ],
                JSON_THROW_ON_ERROR
            )
        );

        self::assertResponseIsSuccessful();

        $this->em->refresh($product);

        self::assertSame('Updated name', $product->getName());
        self::assertSame(100, $product->getPrice());
        self::assertSame(StatusType::INACTIVE, $product->getStatus());
    }

    public function testDeleteProduct(): void
    {
        $product = $this->createProductInDb();
        $id = $product->getId();

        $this->client->request('DELETE', '/api/products/' . $id);

        self::assertResponseIsSuccessful();

        $this->em->clear();

        $deleted = $this->em->getRepository(Product::class)->find($id);
        self::assertNull($deleted);
    }

    private function createProductInDb(): Product
    {
        $product = new Product();
        $product->setName('Test product');
        $product->setPrice(50);
        $product->setStatus(StatusType::ACTIVE);

        $this->em->persist($product);
        $this->em->flush();

        return $product;
    }
}
