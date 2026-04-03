<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Cart\Dto\Cart;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ShopController extends AbstractController
{
    public function __construct(
        private CategoryRepository $categoryRepository,
        private ProductRepository $productRepository,
        private CartHandler $cartHandler,
    ) {
    }

    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('shop/index.html.twig');
    }

    #[Route('/login', name: 'app_login')]
    public function login(): Response
    {
        return $this->render('shop/login.html.twig');
    }

    #[Route('/profile', name: 'app_profile')]
    public function profile(): Response
    {
        return $this->render('shop/profile.html.twig');
    }

    #[Route('/categories', name: 'app_browse_categories')]
    public function browseCategories(): Response
    {
        $categories = $this->categoryRepository->findBy([], ['name' => 'ASC']);

        return $this->render('shop/browse_categories.html.twig', [
            'categories' => $categories,
        ]);
    }

    #[Route('/categories/{id}', name: 'app_products_by_category')]
    public function productsByCategory(int $id): Response
    {
        $category = $this->categoryRepository->find($id);

        if (!$category) {
            throw $this->createNotFoundException('Category not found.');
        }

        $products = $this->productRepository->findBy(
            ['category' => $category],
            ['id' => 'ASC']
        );

        return $this->render('shop/products_by_category.html.twig', [
            'category' => $category,
            'products' => $products,
        ]);
    }

    #[Route('/product/{id}', name: 'app_product_details', methods: ['GET', 'POST'])]
    public function productDetails(int $id, Request $request): Response
    {
        $product = $this->productRepository->find($id);

        if (!$product) {
            throw $this->createNotFoundException('Product not found.');
        }

        if ($request->isMethod('POST')) {
            $quantity = max(1, (int) $request->request->get('quantity', 1));
            $productId = $product->getId();

            if ($productId === null) {
                throw $this->createNotFoundException('Product not found.');
            }

            $this->cartHandler->add(new Cart($productId, $quantity));
            $this->addFlash('success', 'Product added to cart.');

            return $this->redirectToRoute('app_cart');
        }

        return $this->render('shop/product_details.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/cart', name: 'app_cart')]
    public function cart(): Response
    {
        $cartData = $this->cartHandler->get();
        $items = [];
        $subtotal = 0.0;

        $productIds = array_map('intval', array_keys($cartData));
        $products = $productIds === []
            ? []
            : $this->productRepository->findBy(['id' => $productIds]);

        $productsById = [];
        foreach ($products as $product) {
            $productId = $product->getId();
            if ($productId !== null) {
                $productsById[$productId] = $product;
            }
        }

        foreach ($cartData as $productId => $quantity) {
            $product = $productsById[(int) $productId] ?? null;

            if (!$product) {
                continue;
            }

            $lineTotal = (float) $product->getPrice() * (int) $quantity;
            $subtotal += $lineTotal;

            $items[] = [
                'product' => $product,
                'quantity' => (int) $quantity,
                'lineTotal' => $lineTotal,
            ];
        }

        return $this->render('shop/cart.html.twig', [
            'items' => $items,
            'subtotal' => $subtotal,
            'totalQuantity' => $this->cartHandler->count(),
        ]);
    }
}