<?php
require __DIR__.'/shop.php';
requireAdmin($pdo);
checkToken();

$target = '../admin_products.php';
$action = field('action');
$id = filter_var(field('product'), FILTER_VALIDATE_INT);
$uploaded = null;
try {
    if (!in_array($action, ['create','edit','archive','restore'], true)) {
        throw new DomainException('Неизвестное действие.');
    }
    if ($action !== 'create' && (!$id || !queryShop('SELECT 1 FROM products WHERE id_product=?', [$id])->fetchColumn())) {
        throw new DomainException('Товар не найден.');
    }
    if ($action === 'archive' || $action === 'restore') {
        $archive = $action === 'archive';
        queryShop('UPDATE products SET archived_at='.($archive ? 'CURRENT_TIMESTAMP' : 'NULL').' WHERE id_product=?', [$id]);
        redirectShop($target, $archive ? 'Товар перемещён в архив.' : 'Товар снова в продаже.');
    }
    $name = trim(field('name'));
    $description = trim(field('description'));
    $price = trim(field('price'));
    $category = filter_var(field('category_id'), FILTER_VALIDATE_INT);
    if ($name === '' || mb_strlen($name)>150 || mb_strlen($description)>4000) {
        throw new DomainException('Проверьте название и длину описания.');
    }
    if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $price) || (float)$price <= 0) {
        throw new DomainException('Укажите положительную цену с точностью до копеек.');
    }
    if (!$category || !queryShop('SELECT 1 FROM categories WHERE id_category=?', [$category])->fetchColumn()) {
        throw new DomainException('Выберите категорию.');
    }
    $file = $_FILES['image'] ?? null;
    $image = null;
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
            throw new DomainException('Ошибка загрузки. Допустимый размер фото до 5 МБ с учётом настроек PHP.');
        }
        $info = @getimagesize($file['tmp_name']);
        $extensions = [IMAGETYPE_JPEG=>'jpg',IMAGETYPE_PNG=>'png',IMAGETYPE_WEBP=>'webp'];
        if (!$info || !isset($extensions[$info[2]]) || mime_content_type($file['tmp_name']) !== $info['mime']) {
            throw new DomainException('Выберите изображение JPG, PNG или WebP.');
        }
        $image = 'product_'.bin2hex(random_bytes(16)).'.'.$extensions[$info[2]];
        $destination = __DIR__.'/../assets/product_images/'.$image;
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new DomainException('Не удалось сохранить изображение.');
        }
        $uploaded = $destination;
    }
    $fields = [$category,$name,$description,$price,$image];
    if ($action === 'create') {
        if (!$image) {
            throw new DomainException('Добавьте изображение.');
        }
        queryShop('INSERT INTO products(id_category,name,description,price,image) VALUES (?,?,?,?,?)', $fields);
    } else {
        $fields[] = $id;
        queryShop('UPDATE products SET id_category=?, name=?, description=?, price=?, image=COALESCE(?,image)
            WHERE id_product=?', $fields);
    }
    redirectShop($target, 'Товар сохранён.');
} catch (Throwable $e) {
    if ($uploaded) {
        unlink($uploaded);
    }
    if (!$e instanceof DomainException) {
        error_log('Product save: '.$e->getCode());
    }
    redirectShop($target.($action === 'edit' && $id ? '?edit='.$id : ''),
        $e instanceof DomainException ? $e->getMessage() : 'Ошибка сохранения товара.');
}
