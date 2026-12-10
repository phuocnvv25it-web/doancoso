<?php
namespace App\Services;

use App\Helpers\Auth;
use App\Helpers\Session;
use App\Models\CartItem;
use App\Models\Product;
use Exception;
use Throwable;

class CartService
{
    private Product $productModel;
    private CartItem $cartItemModel;
    private ShippingService $shippingService;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->cartItemModel = new CartItem();
        $this->shippingService = new ShippingService();
    }

    /**
     * Get detailed cart with live product data re-verified from database
     */
    public function getCart(?string $shippingAddress = null): array
    {
        return $this->buildCart($this->currentRawCart(), false, $shippingAddress);
    }

    public function getBuyNowCart(?string $shippingAddress = null): array
    {
        $rawCart = Session::get('buy_now', []);
        if (!is_array($rawCart) || $rawCart === []) {
            $quote = $this->shippingService->quote(0, $shippingAddress);
            return ['items' => [], 'subtotal' => 0.0, 'shipping_fee' => $quote['shipping_fee'], 'shipping_quote' => $quote, 'total' => 0.0, 'total_quantity' => 0];
        }
        return $this->buildCart($rawCart, true, $shippingAddress);
    }

    public function getShippingPolicy(): array
    {
        return $this->shippingService->policy();
    }

    public function quoteShipping(float $subtotal, ?string $address): array
    {
        return $this->shippingService->quote($subtotal, $address);
    }

    private function buildCart(array $rawCart, bool $strict = false, ?string $shippingAddress = null): array
    {
        $items = [];
        $subtotal = 0.0;
        $totalQuantity = 0;

        foreach ($rawCart as $productId => $qty) {
            $productId = (int)$productId;
            $qty = (int)$qty;
            if ($qty <= 0) continue;

            $product = $this->productModel->findById($productId);
            if (!$product || $product['is_active'] != 1) {
                if ($strict) {
                    throw new Exception('Sản phẩm mua ngay không còn kinh doanh. Vui lòng chọn sản phẩm khác.');
                }
                // Product was deleted or deactivated
                continue;
            }

            // Actual price from DB (never client-supplied)
            $unitPrice = ($product['sale_price'] > 0 && $product['sale_price'] < $product['price'])
                ? (float)$product['sale_price']
                : (float)$product['price'];

            // Cap requested quantity at max available stock
            $maxStock = (int)$product['stock_quantity'];
            $isOutOfStock = ($maxStock <= 0);
            if ($strict && $isOutOfStock) {
                throw new Exception("Sản phẩm \"{$product['name']}\" hiện đã hết hàng.");
            }
            if ($strict && $qty > $maxStock) {
                throw new Exception("Sản phẩm \"{$product['name']}\" hiện chỉ còn {$maxStock} sản phẩm trong kho.");
            }
            $effectiveQty = $isOutOfStock ? 0 : min($qty, $maxStock);

            $itemSubtotal = $unitPrice * $effectiveQty;
            $subtotal += $itemSubtotal;
            $totalQuantity += $effectiveQty;

            $items[$productId] = [
                'product_id'     => $product['id'],
                'name'           => $product['name'],
                'sku'            => $product['sku'],
                'slug'           => $product['slug'],
                'thumbnail'      => $product['thumbnail'],
                'category_name'  => $product['category_name'],
                'price'          => (float)$product['price'],
                'sale_price'     => $product['sale_price'] ? (float)$product['sale_price'] : null,
                'unit_price'     => $unitPrice,
                'quantity'       => $effectiveQty,
                'max_stock'      => $maxStock,
                'is_out_of_stock'=> $isOutOfStock,
                'subtotal'       => $itemSubtotal,
            ];
        }

        $shippingQuote = $this->shippingService->quote($subtotal, $shippingAddress);
        $shippingFee = $shippingQuote['shipping_fee'];

        return [
            'items'          => $items,
            'subtotal'       => $subtotal,
            'shipping_fee'   => $shippingFee,
            'shipping_quote' => $shippingQuote,
            'total'          => $subtotal + ($shippingFee ?? 0),
            'total_quantity' => $totalQuantity,
        ];
    }

    public function setBuyNow(int $productId, int $quantity): void
    {
        if ($productId <= 0 || $quantity <= 0) {
            throw new Exception('Sản phẩm hoặc số lượng mua ngay không hợp lệ.');
        }
        $product = $this->productModel->findById($productId);
        if (!$product || (int)$product['is_active'] !== 1) {
            throw new Exception('Sản phẩm không tồn tại hoặc đã ngừng kinh doanh.');
        }
        if ((int)$product['stock_quantity'] <= 0) {
            throw new Exception("Sản phẩm \"{$product['name']}\" hiện đã hết hàng.");
        }
        if ($quantity > (int)$product['stock_quantity']) {
            throw new Exception("Sản phẩm \"{$product['name']}\" hiện chỉ còn {$product['stock_quantity']} sản phẩm trong kho.");
        }
        Session::set('buy_now', [$productId => $quantity]);
    }

    public function add(int $productId, int $quantity = 1): array
    {
        if ($quantity <= 0) {
            throw new Exception("Số lượng phải lớn hơn 0.");
        }

        $product = $this->productModel->findById($productId);
        if (!$product || $product['is_active'] != 1) {
            throw new Exception("Sản phẩm không tồn tại hoặc đã ngừng kinh doanh.");
        }

        if ($product['stock_quantity'] <= 0) {
            throw new Exception("Sản phẩm \"{$product['name']}\" hiện đã hết hàng.");
        }

        $userId = Auth::id();
        if ($userId !== null) {
            $this->cartItemModel->beginTransaction();
            try {
                $currentQty = $this->cartItemModel->getQuantity($userId, $productId, true);
                $newQty = $currentQty + $quantity;
                if ($newQty > (int)$product['stock_quantity']) {
                    throw new Exception("Số lượng yêu cầu ({$newQty}) vượt quá tồn kho hiện có ({$product['stock_quantity']}).");
                }
                $this->cartItemModel->setQuantity($userId, $productId, $newQty);
                $this->cartItemModel->commit();
            } catch (Throwable $e) {
                $this->cartItemModel->rollbackIfActive();
                throw $e;
            }
        } else {
            $cart = Session::get('cart', []);
            if (!is_array($cart)) $cart = [];
            $currentQty = (int)($cart[$productId] ?? 0);
            $newQty = $currentQty + $quantity;
            if ($newQty > (int)$product['stock_quantity']) {
                throw new Exception("Số lượng yêu cầu ({$newQty}) vượt quá tồn kho hiện có ({$product['stock_quantity']}).");
            }
            $cart[$productId] = $newQty;
            Session::set('cart', $cart);
        }

        return [
            'success'     => true,
            'cart_count'  => $this->count(),
            'message'     => "Đã thêm \"{$product['name']}\" vào giỏ hàng thành công!"
        ];
    }

    public function update(int $productId, int $quantity): array
    {
        if ($quantity <= 0) {
            $this->remove($productId);
            return [
                'success'    => true,
                'cart_count' => $this->count(),
                'message'    => "Đã xóa sản phẩm khỏi giỏ hàng."
            ];
        }

        $product = $this->productModel->findById($productId);
        if (!$product || $product['is_active'] != 1) {
            $this->remove($productId);
            throw new Exception("Sản phẩm không khả dụng.");
        }

        if ($quantity > $product['stock_quantity']) {
            throw new Exception("Kho chỉ còn {$product['stock_quantity']} sản phẩm.");
        }

        $userId = Auth::id();
        if ($userId !== null) {
            $this->cartItemModel->setQuantity($userId, $productId, $quantity);
        } else {
            $cart = Session::get('cart', []);
            if (!is_array($cart)) $cart = [];
            $cart[$productId] = $quantity;
            Session::set('cart', $cart);
        }

        return [
            'success'    => true,
            'cart_count' => $this->count(),
            'message'    => "Đã cập nhật số lượng thành công."
        ];
    }

    public function remove(int $productId): void
    {
        $userId = Auth::id();
        if ($userId !== null) {
            $this->cartItemModel->remove($userId, $productId);
        } else {
            $cart = Session::get('cart', []);
            if (!is_array($cart)) $cart = [];
            unset($cart[$productId]);
            Session::set('cart', $cart);
        }
    }

    public function clear(): void
    {
        $userId = Auth::id();
        if ($userId !== null) $this->cartItemModel->clear($userId);
        Session::remove('cart');
    }

    public function count(): int
    {
        $userId = Auth::id();
        if ($userId !== null) return $this->cartItemModel->countQuantity($userId);
        $cart = Session::get('cart', []);
        if (!is_array($cart)) return 0;
        return array_sum($cart);
    }

    /** Merge a guest cart into a user's persistent cart, capping quantities at available stock. */
    public function mergeSessionCartIntoUser(int $userId): void
    {
        if ($userId <= 0) return;
        $guestCart = Session::get('cart', []);
        if (!is_array($guestCart) || $guestCart === []) return;

        $this->cartItemModel->beginTransaction();
        try {
            foreach ($guestCart as $productId => $guestQuantity) {
                $productId = (int)$productId;
                $guestQuantity = (int)$guestQuantity;
                if ($productId <= 0 || $guestQuantity <= 0) continue;

                $product = $this->productModel->findById($productId);
                if (!$product || (int)$product['is_active'] !== 1) continue;

                $currentQuantity = $this->cartItemModel->getQuantity($userId, $productId, true);
                $mergedQuantity = $currentQuantity + $guestQuantity;
                $stock = (int)$product['stock_quantity'];
                if ($stock > 0) $mergedQuantity = min($mergedQuantity, $stock);
                if ($mergedQuantity > 0) $this->cartItemModel->setQuantity($userId, $productId, $mergedQuantity);
            }
            $this->cartItemModel->commit();
            Session::remove('cart');
        } catch (Throwable $e) {
            $this->cartItemModel->rollbackIfActive();
            throw $e;
        }
    }

    private function currentRawCart(): array
    {
        $userId = Auth::id();
        if ($userId !== null) return $this->cartItemModel->getForUser($userId);
        $cart = Session::get('cart', []);
        return is_array($cart) ? $cart : [];
    }
}
