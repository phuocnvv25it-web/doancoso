<?php
namespace App\Controllers;

use App\Helpers\Url;
use App\Helpers\Auth;
use App\Helpers\Session;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;

class ProductController extends Controller
{
    private Product $productModel;
    private Brand $brandModel;

    public function __construct()
    {
        parent::__construct();
        $this->productModel = new Product();
        $this->brandModel = new Brand();
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $filters = [
            'category_slug' => !empty($_GET['category']) ? trim($_GET['category']) : null,
            'brand_slug'    => !empty($_GET['brand']) ? trim($_GET['brand']) : null,
            'min_price'     => !empty($_GET['min_price']) ? (float)$_GET['min_price'] : null,
            'max_price'     => !empty($_GET['max_price']) ? (float)$_GET['max_price'] : null,
            'in_stock'      => isset($_GET['in_stock']) && $_GET['in_stock'] !== '' ? (int)$_GET['in_stock'] : null,
            'search'        => !empty($_GET['q']) ? trim($_GET['q']) : null,
            'sort'          => !empty($_GET['sort']) ? trim($_GET['sort']) : 'newest',
        ];

        $products = $this->productModel->getFilteredProducts($filters, $limit, $offset);
        $totalProducts = $this->productModel->countFilteredProducts($filters);
        $totalPages = max(1, (int)ceil($totalProducts / $limit));
        $suggestedProducts = ($totalProducts === 0 && !empty($filters['search'])) ? $this->productModel->getBestSellers(4) : [];

        // Get filter sidebar data
        $categories = $this->categoryModel->getAllActive();
        $brands = $this->brandModel->getAll();

        // Active category / brand object for breadcrumb
        $activeCategory = null;
        if (!empty($filters['category_slug'])) {
            $activeCategory = $this->categoryModel->findBySlug($filters['category_slug']);
        }

        $activeBrand = null;
        if (!empty($filters['brand_slug'])) {
            $activeBrand = $this->brandModel->findBySlug($filters['brand_slug']);
        }

        $pageTitle = 'Sản Phẩm Linh Kiện & Phụ Kiện PC - DaNang PC';
        if ($activeCategory) {
            $pageTitle = $activeCategory['name'] . ' - DaNang PC';
        } elseif (!empty($filters['search'])) {
            $pageTitle = 'Tìm kiếm: ' . htmlspecialchars($filters['search']) . ' - DaNang PC';
        }

        $this->render('products.index', [
            'pageTitle'      => $pageTitle,
            'products'       => $products,
            'suggestedProducts' => $suggestedProducts,
            'totalProducts'  => $totalProducts,
            'page'           => $page,
            'totalPages'     => $totalPages,
            'filters'        => $filters,
            'categories'     => $categories,
            'brands'         => $brands,
            'activeCategory' => $activeCategory,
            'activeBrand'    => $activeBrand,
        ]);
    }

    public function searchSuggestions(): void
    {
        $term = trim((string)($_GET['q'] ?? ''));
        if (mb_strlen($term) < 2) $this->json(['items' => []]);
        $items = array_map(static function (array $product): array {
            return [
                'name' => $product['name'],
                'sku' => $product['sku'],
                'brand' => $product['brand_name'] ?? '',
                'thumbnail' => Url::upload($product['thumbnail'], 'products'),
                'url' => Url::to('product/' . $product['slug']),
            ];
        }, $this->productModel->searchSuggestions($term));
        $this->json(['items' => $items]);
    }

    public function detail(string $slug): void
    {
        $product = $this->productModel->findBySlug($slug);
        if (!$product) {
            http_response_code(404);
            $this->render('pages.404', ['pageTitle' => 'Sản phẩm không tồn tại - DaNang PC']);
            return;
        }

        // Increment view count
        $this->productModel->incrementView($product['id']);

        $recentIds = array_values(array_filter(array_map('intval', Session::get('recently_viewed_products', [])), static fn($id) => $id !== (int)$product['id']));
        array_unshift($recentIds, (int)$product['id']);
        $recentIds = array_slice(array_values(array_unique($recentIds)), 0, 8);
        Session::set('recently_viewed_products', $recentIds);
        $recentlyViewed = $this->productModel->getByIds(array_slice($recentIds, 1), 7);
        $galleryImages = $this->productModel->getImages((int)$product['id']);
        $seenImages = array_column($galleryImages, 'image_url');
        if (!empty($product['thumbnail']) && !in_array($product['thumbnail'], $seenImages, true)) {
            array_unshift($galleryImages, ['id' => 0, 'image_url' => $product['thumbnail'], 'sort_order' => 0]);
        }

        $specs = $this->productModel->getSpecs($product['id']);
        $relatedProducts = $this->productModel->getRelated($product['id'], $product['category_id'], 4);
        $reviewModel = new Review();
        $reviewFilters = [
            'rating' => (int)($_GET['rating'] ?? 0),
            'has_media' => isset($_GET['has_media']) && $_GET['has_media'] === '1',
        ];
        $reviewPage = max(1, (int)($_GET['review_page'] ?? 1));
        $reviewLimit = 8;
        $reviewOffset = ($reviewPage - 1) * $reviewLimit;
        $reviewSummary = $reviewModel->getSummary((int)$product['id']);
        $reviews = $reviewModel->getForProduct((int)$product['id'], $reviewFilters, $reviewLimit, $reviewOffset);
        $reviewCount = $reviewModel->countForProduct((int)$product['id'], $reviewFilters);
        $myReview = null;
        $reviewOrderItem = null;
        if (Auth::check()) {
            $myReview = $reviewModel->getUserReview((int)Auth::id(), (int)$product['id']);
            $reviewOrderItem = $reviewModel->canReview((int)Auth::id(), (int)$product['id']);
        }

        $this->render('products.detail', [
            'pageTitle'       => $product['name'] . ' - DaNang PC',
            'product'         => $product,
            'specs'           => $specs,
            'relatedProducts' => $relatedProducts,
            'galleryImages'   => $galleryImages,
            'recentlyViewed'  => $recentlyViewed,
            'reviewSummary'   => $reviewSummary,
            'reviews'         => $reviews,
            'reviewFilters'   => $reviewFilters,
            'reviewPage'      => $reviewPage,
            'reviewTotalPages'=> max(1, (int)ceil($reviewCount / $reviewLimit)),
            'myReview'        => $myReview,
            'reviewOrderItem' => $reviewOrderItem,
            'isLoggedIn'      => Auth::check(),
        ]);
    }
}
