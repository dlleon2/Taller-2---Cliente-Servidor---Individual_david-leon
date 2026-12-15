<?php

/**
 * Controlador de Productos del gimnasio
 *
 * CRUD de productos y control de inventario (entradas y salidas de stock).
 */

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/BaseController.php';

class ProductController extends BaseController
{
    private $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
    }

    public function index(): void
    {
        $category = $_GET['category'] ?? '';
        $category = array_key_exists($category, Product::CATEGORIES) ? $category : null;
        $products = $this->productModel->getAll($category);
        $categories = Product::CATEGORIES;
        require __DIR__ . '/../views/products/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $old = ['category' => 'supplement', 'stock' => 0, 'min_stock' => 5];
        $categories = Product::CATEGORIES;
        require __DIR__ . '/../views/products/create.php';
    }

    public function store(): void
    {
        $this->requirePostWithCsrf();
        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $this->productModel->create($_POST);
            $this->redirect('product', 'index', ['success' => 'created']);
        }
        $old = $_POST;
        $categories = Product::CATEGORIES;
        require __DIR__ . '/../views/products/create.php';
    }

    public function edit(): void
    {
        $id = $this->intParam($_GET, 'id');
        $product = $id ? $this->productModel->getById($id) : false;
        if (!$product) {
            $this->redirect('product', 'index', ['error' => 'not_found']);
        }
        $errors = [];
        $old = $product;
        $categories = Product::CATEGORIES;
        require __DIR__ . '/../views/products/edit.php';
    }

    public function update(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'id');
        if (!$id || !$this->productModel->getById($id)) {
            $this->redirect('product', 'index', ['error' => 'not_found']);
        }
        $errors = $this->validate($_POST, $id);
        if (empty($errors)) {
            $this->productModel->update($id, $_POST);
            $this->redirect('product', 'index', ['success' => 'updated']);
        }
        $old = $_POST;
        $categories = Product::CATEGORIES;
        require __DIR__ . '/../views/products/edit.php';
    }

    /**
     * POST: entrada (+) o salida/venta (-) de stock.
     */
    public function adjustStock(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'id');
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => -1000, 'max_range' => 1000]
        ]);
        if (!$id || $quantity === false || $quantity === 0) {
            $this->redirect('product', 'index', ['error' => 'not_found']);
        }
        if ($this->productModel->adjustStock($id, (int) $quantity)) {
            $this->redirect('product', 'index', ['success' => 'stock']);
        }
        $this->redirect('product', 'index', ['error' => 'stock']);
    }

    public function delete(): void
    {
        $this->requirePostWithCsrf();
        $id = $this->intParam($_POST, 'id');
        if ($id && $this->productModel->delete($id)) {
            $this->redirect('product', 'index', ['success' => 'deleted']);
        }
        $this->redirect('product', 'index', ['error' => 'delete_failed']);
    }

    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];
        $name = trim($data['name'] ?? '');
        if ($name === '' || mb_strlen($name) > 100) {
            $errors['name'] = 'El nombre es requerido (máx. 100 caracteres)';
        } elseif ($this->productModel->nameExists($name, $excludeId)) {
            $errors['name'] = 'Ya existe un producto con ese nombre';
        }
        if (!array_key_exists($data['category'] ?? '', Product::CATEGORIES)) {
            $errors['category'] = 'Categoría no válida';
        }
        if (!$this->isNumberInRange($data, 'price', 0, 10000)) {
            $errors['price'] = 'El precio debe estar entre 0 y 10000';
        }
        if (!ctype_digit((string) ($data['stock'] ?? '')) || (int) $data['stock'] > 100000) {
            $errors['stock'] = 'El stock debe ser un entero mayor o igual a 0';
        }
        if (!ctype_digit((string) ($data['min_stock'] ?? '')) || (int) $data['min_stock'] > 10000) {
            $errors['min_stock'] = 'El stock mínimo debe ser un entero mayor o igual a 0';
        }
        return $errors;
    }
}
