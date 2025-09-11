<?php
require_once 'ApiBaseController.php';

class ApiProductController extends ApiBaseController
{
    public function postProcess()
    {
        $action = Tools::getValue('action');
        
        switch ($action) {
            case 'list':
                $this->getProductList();
                break;
            case 'detail':
                $this->getProductDetail();
                break;
            case 'search':
                $this->searchProducts();
                break;
            default:
                $this->returnError('Invalid action');
        }
    }
    
    private function getProductList()
    {
        $page = (int)Tools::getValue('page', 1);
        $limit = (int)Tools::getValue('limit', 20);
        $category_id = (int)Tools::getValue('category_id', 0);
        
        $offset = ($page - 1) * $limit;
        
        $sql = 'SELECT p.id_product, pl.name, p.price, p.active, 
                       i.id_image, sa.quantity as stock
                FROM '._DB_PREFIX_.'product p
                LEFT JOIN '._DB_PREFIX_.'product_lang pl ON (p.id_product = pl.id_product AND pl.id_lang = '.(int)$this->context->language->id.')
                LEFT JOIN '._DB_PREFIX_.'image i ON (p.id_product = i.id_product AND i.cover = 1)
                LEFT JOIN '._DB_PREFIX_.'stock_available sa ON (p.id_product = sa.id_product)
                WHERE p.active = 1';
        
        if ($category_id) {
            $sql .= ' AND p.id_product IN (
                        SELECT cp.id_product 
                        FROM '._DB_PREFIX_.'category_product cp 
                        WHERE cp.id_category = '.(int)$category_id.'
                     )';
        }
        
        $sql .= ' ORDER BY p.id_product DESC
                  LIMIT '.(int)$offset.', '.(int)$limit;
        
        $products = Db::getInstance()->executeS($sql);
        
        $formatted_products = [];
        foreach ($products as $product) {
            $formatted_products[] = [
                'id' => (int)$product['id_product'],
                'name' => $product['name'],
                'price' => (float)$product['price'],
                'image' => $product['id_image'] ? 
                    $this->context->link->getImageLink('product', $product['id_image']) : null,
                'stock' => (int)$product['stock'],
                'in_stock' => (int)$product['stock'] > 0
            ];
        }
        
        $this->returnSuccess([
            'products' => $formatted_products,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'has_more' => count($formatted_products) == $limit
            ]
        ]);
    }
    
    private function getProductDetail()
    {
        $id_product = (int)Tools::getValue('id_product');
        
        if (\!$id_product) {
            $this->returnError('Product ID is required');
        }
        
        $product = new Product($id_product, true, $this->context->language->id);
        
        if (\!Validate::isLoadedObject($product) || \!$product->active) {
            $this->returnError('Product not found', 404);
        }
        
        $images = $product->getImages($this->context->language->id);
        $formatted_images = [];
        foreach ($images as $image) {
            $formatted_images[] = [
                'id' => $image['id_image'],
                'url' => $this->context->link->getImageLink($product->link_rewrite, $image['id_image'], 'large_default'),
                'is_cover' => $image['cover']
            ];
        }
        
        $stock = StockAvailable::getQuantityAvailableByProduct($id_product);
        
        $product_data = [
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'description_short' => $product->description_short,
            'price' => $product->getPrice(),
            'images' => $formatted_images,
            'stock' => $stock,
            'in_stock' => $stock > 0,
            'category_id' => $product->id_category_default
        ];
        
        $this->returnSuccess($product_data);
    }
    
    private function searchProducts()
    {
        $query = Tools::getValue('q');
        $page = (int)Tools::getValue('page', 1);
        $limit = (int)Tools::getValue('limit', 20);
        
        if (\!$query) {
            $this->returnError('Search query is required');
        }
        
        $offset = ($page - 1) * $limit;
        
        $sql = 'SELECT p.id_product, pl.name, p.price, p.active, 
                       i.id_image, sa.quantity as stock
                FROM '._DB_PREFIX_.'product p
                LEFT JOIN '._DB_PREFIX_.'product_lang pl ON (p.id_product = pl.id_product AND pl.id_lang = '.(int)$this->context->language->id.')
                LEFT JOIN '._DB_PREFIX_.'image i ON (p.id_product = i.id_product AND i.cover = 1)
                LEFT JOIN '._DB_PREFIX_.'stock_available sa ON (p.id_product = sa.id_product)
                WHERE p.active = 1 AND pl.name LIKE "%'.pSQL($query).'%"
                ORDER BY p.id_product DESC
                LIMIT '.(int)$offset.', '.(int)$limit;
        
        $products = Db::getInstance()->executeS($sql);
        
        $formatted_products = [];
        foreach ($products as $product) {
            $formatted_products[] = [
                'id' => (int)$product['id_product'],
                'name' => $product['name'],
                'price' => (float)$product['price'],
                'image' => $product['id_image'] ? 
                    $this->context->link->getImageLink('product', $product['id_image']) : null,
                'stock' => (int)$product['stock'],
                'in_stock' => (int)$product['stock'] > 0
            ];
        }
        
        $this->returnSuccess([
            'products' => $formatted_products,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'has_more' => count($formatted_products) == $limit
            ],
            'query' => $query
        ]);
    }
}
EOF < /dev/null