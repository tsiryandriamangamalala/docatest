<?php

namespace App\Controller;

use App\Dto\CreateProductDto;
use App\Dto\UpdateProductDto;
use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Service\Job\Product as ProductJob;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Uid\Uuid;

#[Route('/api/products')]
class ProductController extends AbstractController
{
    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        ValidatorInterface $validator,
        EntityManagerInterface $entityManager,
        ProductJob $productJob
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        $dto = new CreateProductDto();
        $dto->name = $data['name'] ?? '';
        $dto->sku = $productJob->createSku($dto->name);
        $dto->price = $data['price'] ?? 0;

        $errors = $validator->validate($dto);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        $productRepo = $entityManager->getRepository(Product::class);
        $product = $productRepo->saveNewProduct($dto);


        return $this->json([
            'id' => $product->getId(),
            'name' => $product->getName(),
            'sku' => $product->getSku(),
            'price' => $product->getPrice(),
            'createdAt' => $product->getCreatedAt()->format(\DateTime::ATOM),
        ], 201);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(Uuid $id, EntityManagerInterface $em): JsonResponse
    {
        $product = $em->getRepository(Product::class)->find($id);

        if (!$product) {
            return $this->json(['error' => 'Product not found'], 404);
        }

        return $this->json($product, 200);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(
        Uuid $id,
        Request $request,
        ValidatorInterface $validator,
        ProductRepository $productRepo
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        $product = $productRepo->updateProduct($data, $id, $validator);

        if (!$product) {
            return $this->json(['error' => 'Product not found or invalid input'], 404);
        }

        return $this->json([
            'id' => $product->getId(),
            'name' => $product->getName(),
            'sku' => $product->getSku(),
            'price' => $product->getPrice(),
            'updatedAt' => $product->getUpdatedAt()?->format(\DateTime::ATOM),
        ]);
    }
}