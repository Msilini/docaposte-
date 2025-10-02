<?php 

namespace App\Controller;

use App\DTO\CreateProductDTO;
use App\DTO\UpdateProductDTO;
use App\Entity\Product;
use App\Service\SkuGenerator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/api/products')]
class ProductController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private ValidatorInterface $validator,
        private SkuGenerator $skuGenerator
    ) {}

    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $dto = new CreateProductDTO();
        $dto->name = $data['name'] ?? '';
        $dto->price = $data['price'] ?? 0;

        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            return $this->json($errors, 400);
        }

        $product = new Product();
        $product->setName($dto->name);
        $product->setPrice($dto->price);
        $product->setSku($this->skuGenerator->generate($dto->name));
        $product->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($product);
        $this->em->flush();

        return $this->json($product, 201);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function get(string $id): JsonResponse
    {
        $product = $this->em->getRepository(Product::class)->find($id);

        if (!$product) {
            return $this->json(['error' => 'Product not found'], 404);
        }

        return $this->json($product);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(string $id, Request $request): JsonResponse
    {
        $product = $this->em->getRepository(Product::class)->find($id);

        if (!$product) {
            return $this->json(['error' => 'Product not found'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $dto = new UpdateProductDTO();
        $dto->name = $data['name'] ?? '';
        $dto->price = $data['price'] ?? 0;

        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            return $this->json($errors, 400);
        }

        $product->setName($dto->name);
        $product->setPrice($dto->price);
        $product->setUpdatedAt(new \DateTimeImmutable());

        $this->em->flush();

        return $this->json($product);
    }
}
?>