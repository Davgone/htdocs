<?php

namespace App\Controller;

use App\Entity\Restaurant;
use App\Repository\RestaurantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('api/restaurant', name: 'app_api_restaurant_')]
class RestaurantController extends AbstractController
{
   public function __construct(private EntityManagerInterface $manager, private RestaurantRepository $repository)
   {

   }

    #[Route(name:'new', methods:'POST')]
    public function new(): Response
    {
        $restaurant = new Restaurant();
        $restaurant->setName(name:'Quai Antique');
        $restaurant->setDescription(description:'Des recettes uniques du Père Michaut');
        $restaurant->setCreatedAt(new \DateTimeImmutable());

        $this->manager->persist($restaurant);
        $this->manager->flush();

        return $this->json(
            ['message' => "Restaurant ressource created with {$restaurant->getId()} id."],
            status: Response::HTTP_CREATED
        );
    }

    #[Route('/{id}', name:'show', methods:'GET')]
    public function show(int $id): Response
    {
        $restaurant = $this->repository->findOneBy(['id' => $id]);
    
        if (!$restaurant) {
            throw new \Exception (message: "No Restaurant found for {$id} id");
        }

        return $this->json(['message' => "A restaurant was found : {$restaurant->getName()} for {$restaurant->getId()} id."]);
    }

    #[Route('/{id}', name: 'edit', methods: ['PUT'])]
    public function edit(int $id): Response
    {
        // $restaurant=Chercher restaurant id = 1
        if (!$restaurant) {
            throw new \Exception (message: "No Restaurant found for {$id} id");
        }

    $restaurant->setName('Restaurant name updated');

        return $this->redirectToRoute(route: 'app_api_restaurant_show', parameters: ['id' => $restaurant->getId()]);
    }

    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(int $id): Response
    {
        // $restaurant = Récupérer le restaurant en base de données via son id = 1
        if (!$restaurant) {
            throw new \Exception("No Restaurant found for {$id} id");
        }

        return $this->json(['message' => "Restaurant resource deleted"], status: Response::HTTP_NO_CONTENT);
    }
}
