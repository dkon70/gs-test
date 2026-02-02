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
use OpenApi\Attributes as OA;
use Nelmio\ApiDocBundle\Attribute\Model;

#[Route(path: '/api/products')]
final class ProductController extends AbstractController
{
    #[OA\Get(
        path: '/api/products/{id}',
        summary: 'Получить продукт по ID',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Продукт найден',
                content: new OA\JsonContent(ref: new Model(type: Product::class))
            ),
            new OA\Response(response: 404, description: 'Продукт не найден')
        ]
    )]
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
    #[OA\Post(
        path: '/api/products',
        summary: 'Создать продукт',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: new Model(type: Product::class))
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Продукт создан',
                content: new OA\JsonContent(ref: new Model(type: Product::class))
            ),
            new OA\Response(response: 400, description: 'Ошибка валидации')
        ]
    )]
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
    #[OA\Patch(
        path: '/api/products/{id}',
        summary: 'Обновить продукт',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: new Model(type: Product::class))
        ),
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Продукт обновлён',
                content: new OA\JsonContent(ref: new Model(type: Product::class))
            )
        ]
    )]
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

    #[OA\Delete(
        path: '/api/products/{id}',
        summary: 'Удалить продукт',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Продукт удален')
        ]
    )]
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
