<?php
namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Helpers\Format;
use App\Helpers\Session;
use App\Helpers\Upload;
use App\Helpers\Url;
use App\Helpers\Validator;
use App\Middleware\AdminMiddleware;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    private Product $productModel;
    private Brand $brandModel;

    public function __construct()
    {
        parent::__construct();
        AdminMiddleware::handle();
        $this->productModel = new Product();
        $this->brandModel = new Brand();
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 15;
        $offset = ($page - 1) * $limit;

        $filters = [
            'category_id'      => !empty($_GET['category_id']) ? (int)$_GET['category_id'] : null,
            'search'           => !empty($_GET['q']) ? trim($_GET['q']) : null,
            'include_inactive' => true,
        ];

        $products = $this->productModel->getFilteredProducts($filters, $limit, $offset);
        $totalProducts = $this->productModel->countFilteredProducts($filters);
        $totalPages = max(1, (int)ceil($totalProducts / $limit));

        $categories = $this->categoryModel->getAll();

        $this->render('admin.products.index', [
            'pageTitle'     => 'Quản Lý Sản Phẩm - DaNang PC Admin',
            'products'      => $products,
            'totalProducts' => $totalProducts,
            'page'          => $page,
            'totalPages'    => $totalPages,
            'filters'       => $filters,
            'categories'    => $categories,
        ], 'admin');
    }

    public function create(): void
    {
        $categories = $this->categoryModel->getAllActive();
        $brands = $this->brandModel->getAll();

        $this->render('admin.products.create', [
            'pageTitle'  => 'Thêm Sản Phẩm Mới - DaNang PC Admin',
            'categories' => $categories,
            'brands'     => $brands,
        ], 'admin');
    }

    public function store(): void
    {
        $this->validateCsrf();
        if (!$this->validateProductInput('admin/products/create')) return;

        $uploaded = [];
        try {
            $thumbnailUpload = $this->handleImageUpload('thumbnail');
            if ($thumbnailUpload) $uploaded[] = $thumbnailUpload;
            $galleryUploads = $this->handleGalleryUploads();
            $uploaded = array_merge($uploaded, $galleryUploads);

            $coverIndex = filter_var($_POST['cover_new_index'] ?? null, FILTER_VALIDATE_INT);
            $thumbnail = $thumbnailUpload;
            if ($coverIndex !== false && isset($galleryUploads[$coverIndex])) $thumbnail = $galleryUploads[$coverIndex];
            if (!$thumbnail && $galleryUploads) $thumbnail = $galleryUploads[0];

            $sku = strtoupper(trim($_POST['sku']));
            $slugInput = !empty($_POST['slug']) ? $_POST['slug'] : $_POST['name'];
            $slug = $this->uniqueSlug($slugInput);
            $this->productModel->beginTransaction();
            $productId = $this->productModel->create($this->productData($thumbnail, $sku, $slug));
            $sort = 0;
            foreach (array_values(array_unique($uploaded)) as $image) $this->productModel->addImage($productId, $image, $sort++);
            $this->productModel->saveSpecs($productId, $this->postedSpecs());
            $this->productModel->commit();
        } catch (\Throwable $e) {
            if ($this->productModel->inTransaction()) $this->productModel->rollBack();
            foreach (array_unique($uploaded) as $image) Upload::delete($image, 'products');
            Session::setFlash('error', $e instanceof \RuntimeException ? $e->getMessage() : 'Không thể lưu sản phẩm. Vui lòng kiểm tra dữ liệu và thử lại.');
            Url::redirect('admin/products/create');
            return;
        }

        Session::setFlash('success', 'Thêm sản phẩm mới thành công!');
        Url::redirect('admin/products');
    }
    public function edit(string $id): void
    {
        $product = $this->productModel->findById((int)$id);
        if (!$product) {
            Session::setFlash('error', 'Sản phẩm không tồn tại.');
            Url::redirect('admin/products');
            return;
        }

        $categories = $this->categoryModel->getAll();
        $brands = $this->brandModel->getAll();
        $specs = $this->productModel->getSpecs($product['id']);
        $galleryImages = $this->productModel->getImages((int)$product['id']);

        $this->render('admin.products.edit', [
            'pageTitle'  => 'Chỉnh Sửa Sản Phẩm: ' . $product['name'],
            'product'    => $product,
            'categories' => $categories,
            'brands'     => $brands,
            'specs'      => $specs,
            'galleryImages' => $galleryImages,
        ], 'admin');
    }

    public function update(string $id): void
    {
        $this->validateCsrf();
        $productId = (int)$id;
        $product = $this->productModel->findById($productId);
        if (!$product) {
            Session::setFlash('error', 'S?n ph?m kh?ng t?n t?i.');
            Url::redirect('admin/products');
            return;
        }
        if (!$this->validateProductInput('admin/products/edit/' . $productId, $productId)) return;

        $uploaded = [];
        $removedImages = [];
        try {
            $thumbnailUpload = $this->handleImageUpload('thumbnail');
            if ($thumbnailUpload) $uploaded[] = $thumbnailUpload;
            $galleryUploads = $this->handleGalleryUploads();
            $uploaded = array_merge($uploaded, $galleryUploads);

            $existingImages = $this->productModel->getImages($productId);
            $removeIds = array_values(array_unique(array_filter(array_map('intval', $_POST['remove_image_ids'] ?? []), static fn($imageId) => $imageId > 0)));
            $remainingImages = $existingImages;
            foreach ($removeIds as $removeId) {
                $image = $this->productModel->findImage($removeId, $productId);
                if ($image) {
                    $removedImages[] = $image;
                    $remainingImages = array_values(array_filter($remainingImages, static fn($row) => (int)$row['id'] !== $removeId));
                }
            }

            $coverChoice = (string)($_POST['cover_choice'] ?? 'current');
            $coverIndex = filter_var($_POST['cover_new_index'] ?? null, FILTER_VALIDATE_INT);
            if ($coverIndex !== false && isset($galleryUploads[$coverIndex])) {
                $thumbnail = $galleryUploads[$coverIndex];
            } elseif ($thumbnailUpload) {
                $thumbnail = $thumbnailUpload;
            } elseif (preg_match('/^image:(\d+)$/', $coverChoice, $matches)) {
                $chosen = $this->productModel->findImage((int)$matches[1], $productId);
                $thumbnail = $chosen && !in_array((int)$chosen['id'], $removeIds, true) ? $chosen['image_url'] : null;
            } else {
                $thumbnail = $product['thumbnail'];
            }

            if ($thumbnail && in_array($thumbnail, array_column($removedImages, 'image_url'), true)) $thumbnail = null;
            if (!$thumbnail) {
                $thumbnail = $remainingImages[0]['image_url'] ?? ($galleryUploads[0] ?? $thumbnailUpload);
            }

            $sku = strtoupper(trim($_POST['sku']));
            $slugInput = !empty($_POST['slug']) ? $_POST['slug'] : $_POST['name'];
            $slug = $this->uniqueSlug($slugInput, $productId);
            $this->productModel->beginTransaction();
            $this->productModel->update($productId, $this->productData($thumbnail, $sku, $slug));
            foreach ($removeIds as $removeId) $this->productModel->deleteImage($removeId, $productId);

            $nextOrder = 0;
            foreach ($remainingImages as $image) $nextOrder = max($nextOrder, (int)$image['sort_order'] + 1);
            foreach (array_values(array_unique($uploaded)) as $image) {
                if (!in_array($image, array_column($remainingImages, 'image_url'), true)) {
                    $this->productModel->addImage($productId, $image, $nextOrder++);
                }
            }
            $this->productModel->saveSpecs($productId, $this->postedSpecs());
            $this->productModel->commit();

            foreach ($removedImages as $image) {
                if (!$this->productModel->isImageReferenced($image['image_url'])) Upload::delete($image['image_url'], 'products');
            }
            if ($product['thumbnail'] && $product['thumbnail'] !== $thumbnail && !$this->productModel->isImageReferenced($product['thumbnail'])) {
                Upload::delete($product['thumbnail'], 'products');
            }
        } catch (\Throwable $e) {
            if ($this->productModel->inTransaction()) $this->productModel->rollBack();
            foreach (array_unique($uploaded) as $image) Upload::delete($image, 'products');
            Session::setFlash('error', $e instanceof \RuntimeException ? $e->getMessage() : 'Không thể cập nhật sản phẩm. Vui lòng kiểm tra dữ liệu và thử lại.');
            Url::redirect('admin/products/edit/' . $productId);
            return;
        }

        Session::setFlash('success', 'Cập nhật sản phẩm thành công!');
        Url::redirect('admin/products');
    }
    public function delete(string $id): void
    {
        $this->validateCsrf();
        $productId = (int)$id;

        try {
            $ok = $this->productModel->delete($productId);
            if ($ok) {
                Session::setFlash('success', 'Đã xóa sản phẩm thành công.');
            } else {
                Session::setFlash('error', 'Không thể xóa sản phẩm do đang có trong đơn hàng của khách.');
            }
        } catch (\Exception $e) {
            Session::setFlash('error', 'Không thể xóa sản phẩm này vì đã phát sinh giao dịch trong đơn hàng.');
        }

        Url::redirect('admin/products');
    }

    private function validateProductInput(string $redirectPath, ?int $exceptId = null): bool
    {
        $validator = Validator::make($_POST);
        $validator->required('name', 'Vui lòng nhập tên sản phẩm.')
                  ->required('sku', 'Vui lòng nhập mã SKU.')
                  ->required('category_id', 'Vui lòng chọn danh mục.')
                  ->required('price', 'Vui lòng nhập giá bán.')
                  ->numeric('price', 'Giá bán phải là số.')
                  ->minVal('price', 0, 'Giá bán không thể âm.')
                  ->numeric('stock_quantity', 'Tồn kho phải là số.')
                  ->minVal('stock_quantity', 0, 'Tồn kho không thể âm.');
        $sku = strtoupper(trim((string)($_POST['sku'] ?? '')));
        if ($sku !== '' && $this->productModel->skuExists($sku, $exceptId)) {
            Session::setFlash('error', 'Mã SKU đã tồn tại. Vui lòng nhập mã khác.');
            Url::redirect($redirectPath);
            return false;
        }
        $price = (float)($_POST['price'] ?? 0);
        if (!empty($_POST['sale_price']) && (!is_numeric($_POST['sale_price']) || (float)$_POST['sale_price'] < 0 || (float)$_POST['sale_price'] >= $price)) {
            Session::setFlash('error', 'Giá khuyến mãi phải là số và thấp hơn giá niêm yết.');
            Url::redirect($redirectPath);
            return false;
        }
        if ($validator->fails()) {
            Session::setFlash('error', implode('<br>', $validator->errors()));
            Url::redirect($redirectPath);
            return false;
        }
        return true;
    }

    private function uniqueSlug(string $value, ?int $exceptId = null): string
    {
        $base = Format::slug($value);
        if ($base === '') $base = 'san-pham';
        $slug = $base;
        $suffix = 2;
        while ($this->productModel->slugExists($slug, $exceptId)) $slug = $base . '-' . $suffix++;
        return $slug;
    }

    private function productData(?string $thumbnail, string $sku, string $slug): array
    {
        return [
            'category_id' => (int)($_POST['category_id'] ?? 0),
            'brand_id' => !empty($_POST['brand_id']) ? (int)$_POST['brand_id'] : null,
            'name' => trim((string)($_POST['name'] ?? '')),
            'sku' => $sku,
            'slug' => $slug,
            'price' => (float)($_POST['price'] ?? 0),
            'sale_price' => !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null,
            'stock_quantity' => (int)($_POST['stock_quantity'] ?? 0),
            'thumbnail' => $thumbnail,
            'short_description' => !empty($_POST['short_description']) ? trim($_POST['short_description']) : null,
            'description' => !empty($_POST['description']) ? trim($_POST['description']) : null,
            'is_featured' => isset($_POST['is_featured']),
            'is_active' => isset($_POST['is_active']),
        ];
    }

    private function postedSpecs(): array
    {
        $specs = [];
        foreach (($_POST['spec_names'] ?? []) as $index => $name) {
            $value = $_POST['spec_values'][$index] ?? '';
            if (trim((string)$name) !== '' && trim((string)$value) !== '') {
                $specs[] = ['name' => trim((string)$name), 'value' => trim((string)$value)];
            }
        }
        return $specs;
    }

    private function handleGalleryUploads(): array
    {
        $field = $_FILES['gallery_images'] ?? null;
        if (!$field || !isset($field['name']) || !is_array($field['name'])) return [];
        $files = [];
        foreach ($field['name'] as $index => $name) {
            if ($name !== '' && (int)($field['error'][$index] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $files[] = [
                    'name' => $name,
                    'type' => $field['type'][$index] ?? '',
                    'tmp_name' => $field['tmp_name'][$index] ?? '',
                    'error' => $field['error'][$index] ?? UPLOAD_ERR_NO_FILE,
                    'size' => $field['size'][$index] ?? 0,
                ];
            }
        }
        if (count($files) > 10) throw new \RuntimeException('Vui lòng chọn tối đa 10 ảnh cho thư viện.');
        $stored = [];
        try {
            foreach ($files as $file) $stored[] = $this->storeProductImage($file);
        } catch (\Throwable $e) {
            foreach ($stored as $filename) Upload::delete($filename, 'products');
            throw $e;
        }
        return $stored;
    }

    private function storeProductImage(array $file): string
    {
        return Upload::store(
            $file,
            'products',
            ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'],
            5 * 1024 * 1024,
            'prod'
        );
    }

    private function handleImageUpload(string $inputName, string $subfolder = 'products'): ?string
    {
        $file = $_FILES[$inputName] ?? null;
        if (!$file || (int)($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
        if ($subfolder !== 'products') throw new \RuntimeException('Thư mục ảnh không hợp lệ.');
        return $this->storeProductImage($file);
    }
}
