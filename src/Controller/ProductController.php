<?php

namespace App\Controller;

use App\Entity\Product;
use App\Utils\ViolationsHandler;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Exception\ExceptionInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route(path: '/products')]
final class ProductController extends AbstractController
{
    #[Route('/{id}', name: 'get_product_by_id', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function getById(
        Product $product,
    ): JsonResponse
    {
        return $this->json($product);
    }

    /**
     * @throws ExceptionInterface
     */
    #[Route(methods: ['POST'])]
    public function createProduct(
        EntityManagerInterface $em,
        SerializerInterface $serializer,
        ValidatorInterface $validator,
        ViolationsHandler $violationsHandler,
        Request $request,
    ): JsonResponse
    {
        $data = $serializer->deserialize($request->getContent(), Product::class, 'json');

        $errors = $validator->validate($data);

        if (count($errors)) {
            return $this->json($violationsHandler->getErrorMessages($errors), Response::HTTP_BAD_REQUEST);
        }

        $em->persist($data);
        $em->flush();

        return $this->json($data);
    }

    /**
     * @throws ExceptionInterface
     */
    #[Route(path: '/{id}', requirements: ['id' => '\d+'], methods: ['PATCH'])]
    public function updateProduct(
        Product $product,
        ValidatorInterface $validator,
        ViolationsHandler $violationsHandler,
        SerializerInterface $serializer,
        EntityManagerInterface $em,
        Request $request,
    ): JsonResponse
    {
        $serializer->deserialize(
            $request->getContent(),
            Product::class,
            'json',
            ['object_to_populate' => $product, 'allow_extra_attributes' => false]
        );


        $errors = $validator->validate($product);

        if (count($errors)) {
            return $this->json($violationsHandler->getErrorMessages($errors), Response::HTTP_BAD_REQUEST);
        }

        $em->flush();

        return $this->json($product);
    }

    #[Route(path: '/{id}', name: 'delete_product', requirements: ['id' => '\d+'], methods: ['DELETE'])]
    public function deleteProduct(
        EntityManagerInterface $em,
        Product $product,
    ): JsonResponse
    {
        $em->remove($product);
        $em->flush();

        return $this->json(null);
    }
}
