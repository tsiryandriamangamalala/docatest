<?php

namespace App\Repository;

use App\Dto\UpdateProductDto;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\Uuid;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    public function saveNewProduct($dto)
    {
        $product = new Product();
        $product->setId(Uuid::v4());
        $product->setName($dto->name);
        $product->setSku($dto->sku);
        $product->setPrice($dto->price);
        $product->setCreatedAt(new \DateTimeImmutable());

        $em = $this->getEntityManager();
        $em->persist($product);
        $em->flush();

        return $product;
    }

    public function updateProduct($data, $id, $validator)
    {
        $em = $this->getEntityManager();
        $product = $em->getRepository(Product::class)->find($id);

        if (!$product) {
            return null;
        }

        $dto = new UpdateProductDto();
        $dto->name = $data['name'] ?? null;
        $dto->sku = $data['sku'] ?? null;
        $dto->price = $data['price'] ?? null;

        $errors = $validator->validate($dto);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        if ($dto->name !== null) {
            $product->setName($dto->name);
        }
        if ($dto->sku !== null) {
            $product->setSku($dto->sku);
        }
        if ($dto->price !== null) {
            $product->setPrice($dto->price);
        }
        $product->setUpdatedAt(new \DateTimeImmutable());

        $em = $this->getEntityManager();
        $em->flush();

        return $product;
    }



}