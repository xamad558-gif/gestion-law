<?php
// admin_products.php
if (getenv('GESTION_LAW_ENABLE_ADMIN') !== '1') {
    http_response_code(403);
    exit('Administration is disabled in the educational demo.');
}
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id               = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $manufacturer_id  = 1;
    $name             = mysqli_real_escape_string($conn, $_POST['name']);
    $alias            = mysqli_real_escape_string($conn, $_POST['alias']);
    $short_description= mysqli_real_escape_string($conn, $_POST['short_description']);
    $description      = mysqli_real_escape_string($conn, $_POST['description']);
    $price            = (float)$_POST['price'];
    $image            = mysqli_real_escape_string($conn, $_POST['image']);
    $meta_keywords    = mysqli_real_escape_string($conn, $_POST['meta_keywords']);
    $meta_description = mysqli_real_escape_string($conn, $_POST['meta_description']);
    $meta_title       = mysqli_real_escape_string($conn, $_POST['meta_title']);
    $available        = isset($_POST['available']) ? 1 : 0;

    if ($id > 0) {

        $sql = "UPDATE product SET
                  manufacturer_id  = $manufacturer_id,
                  name             = '$name',
                  alias            = '$alias',
                  short_description= '$short_description',
                  description      = '$description',
                  price            = $price,
                  image            = '$image',
                  available        = $available,
                  meta_keywords    = '$meta_keywords',
                  meta_description = '$meta_description',
                  meta_title       = '$meta_title'
                WHERE id = $id";
    } else {

        $sql = "INSERT INTO product
                (manufacturer_id, name, alias, short_description, description, price, image, available,
                 meta_keywords, meta_description, meta_title)
                VALUES
                ($manufacturer_id, '$name', '$alias', '$short_description', '$description',
                 $price, '$image', $available,
                 '$meta_keywords', '$meta_description', '$meta_title')";
    }

    mysqli_query($conn, $sql);
    header("Location: admin_products.php");
    exit;
}

if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM product WHERE id = $delete_id");
    header("Location: admin_products.php");
    exit;
}

$allowedSort = ['id', 'name', 'price'];
$sort = (isset($_GET['sort']) && in_array($_GET['sort'], $allowedSort, true))
    ? $_GET['sort']
    : 'id';

$result = mysqli_query($conn, "SELECT * FROM product ORDER BY $sort ASC");

$editProduct = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $resEdit = mysqli_query($conn, "SELECT * FROM product WHERE id = $edit_id");
    $editProduct = mysqli_fetch_assoc($resEdit);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админка - Услуги Гестион</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body { background:#f8f8f8; font-family: Arial, sans-serif; }
        .container {
            max-width: 1100px;
            margin: 20px auto;
            background:#fff;
            padding:20px;
            border-radius:8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1, h2 { margin-bottom: 10px; }
        table { width:100%; border-collapse: collapse; margin-top:20px; }
        th, td { border:1px solid #ddd; padding:8px; font-size:14px; }
        th { background:#eee; }
        a { text-decoration:none; }
        .btn { padding:4px 8px; border-radius:4px; font-size:12px; border:none; cursor:pointer; }
        .btn-edit { background:#007bff; color:#fff; }
        .btn-del { background:#dc3545; color:#fff; }
        .form-row { margin-bottom:10px; }
        label { display:block; font-weight:bold; margin-bottom:4px; }
        input[type="text"], textarea, input[type="number"] {
            width:100%; padding:6px; box-sizing:border-box;
        }
        .top-links { margin-bottom: 15px; }
        .img-preview {
            margin-top:8px;
            max-width:180px;
            max-height:120px;
            border:1px solid #ccc;
            border-radius:4px;
            object-fit:cover;
        }
        .small-note {
            font-size:12px;
            color:#777;
        }
    </style>
</head>
<body>
<div class="container">

    <div class="top-links">
        <a href="index.php">&larr; На сайт</a>
    </div>

    <h1>Админка: услуги (product)</h1>

    <h2><?php echo $editProduct ? 'Редактировать услугу' : 'Добавить услугу'; ?></h2>

    <form method="post" action="admin_products.php">
        <?php if ($editProduct): ?>
            <input type="hidden" name="id" value="<?php echo (int)$editProduct['id']; ?>">
        <?php endif; ?>

        <div class="form-row">
            <label>Название услуги (name)</label>
            <input type="text" name="name" required
                   value="<?php echo htmlspecialchars($editProduct['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-row">
            <label>Алиас (alias)</label>
            <input type="text" name="alias" required
                   value="<?php echo htmlspecialchars($editProduct['alias'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                   placeholder="registraciya-kompanii">
        </div>

        <div class="form-row">
            <label>Краткое описание (short_description)</label>
            <textarea name="short_description" rows="3" required><?php
                echo htmlspecialchars($editProduct['short_description'] ?? '', ENT_QUOTES, 'UTF-8');
            ?></textarea>
        </div>

        <div class="form-row">
            <label>Полное описание (description)</label>
            <textarea name="description" rows="5" required><?php
                echo htmlspecialchars($editProduct['description'] ?? '', ENT_QUOTES, 'UTF-8');
            ?></textarea>
        </div>

        <div class="form-row">
            <label>Цена (price)</label>
            <input type="number" step="0.01" name="price" required
                   value="<?php echo isset($editProduct['price']) ? htmlspecialchars($editProduct['price'], ENT_QUOTES, 'UTF-8') : '0.00'; ?>">
        </div>

        <div class="form-row">
            <label>Путь к картинке (image)</label>
            <input type="text" name="image"
                   value="<?php echo htmlspecialchars($editProduct['image'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                   placeholder="img/service1.jpg или https://...">
            <div class="small-note">
                В каталоге иллюстрация выбирается по псевдониму услуги.
            </div>

            <?php if ($editProduct): ?>
                <div class="small-note" style="margin-top:6px;">Предпросмотр:</div>
                <?php
                $id = (int)$editProduct['id'];
                $imgSrc = demo_image_for_product($editProduct['alias']);
                ?>
                <img src="<?php echo $imgSrc; ?>" alt="" class="img-preview"
                     onerror="this.style.display='none';">
                <div style="margin-top:6px;">
                    <a href="upload_image.php?id=<?php echo $id; ?>" class="btn btn-edit">
                        Загрузить изображение (в БД)
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-row">
            <label>Meta keywords</label>
            <input type="text" name="meta_keywords"
                   value="<?php echo htmlspecialchars($editProduct['meta_keywords'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-row">
            <label>Meta description</label>
            <input type="text" name="meta_description"
                   value="<?php echo htmlspecialchars($editProduct['meta_description'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-row">
            <label>Meta title</label>
            <input type="text" name="meta_title"
                   value="<?php echo htmlspecialchars($editProduct['meta_title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-row">
            <label>
                <input type="checkbox" name="available"
                    <?php
                    $checked = $editProduct ? ((int)$editProduct['available'] === 1) : true;
                    echo $checked ? 'checked' : '';
                    ?>
                >
                Доступно (available)
            </label>
        </div>

        <button type="submit" class="btn btn-edit">
            <?php echo $editProduct ? 'Сохранить изменения' : 'Добавить услугу'; ?>
        </button>
    </form>

    <hr>

    <h2>Список услуг</h2>
    <p>Сортировать по:
        <a href="?sort=id">ID</a> |
        <a href="?sort=name">Название</a> |
        <a href="?sort=price">Цена</a>
    </p>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Цена</th>
            <th>Доступно</th>
            <th>Картинка</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo (int)$row['id']; ?></td>
                <td>
                    <?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?><br>
                    <small style="color:#777;">alias: <?php echo htmlspecialchars($row['alias'], ENT_QUOTES, 'UTF-8'); ?></small>
                </td>
                <td><?php echo number_format((float)$row['price'], 2, '.', ' '); ?></td>
                <td><?php echo $row['available'] ? 'Да' : 'Нет'; ?></td>
                <td>
                    <?php if (!empty($row['image'])): ?>
                        <span style="color:green;font-size:12px;">URL</span>
                    <?php else: ?>
                        <span style="color:#aaa;font-size:12px;">нет URL</span>
                    <?php endif; ?>
                    <br>
                    <a href="upload_image.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-edit" style="margin-top:4px;">
                        Загрузить в БД
                    </a>
                </td>
                <td>
                    <a class="btn btn-edit" href="?edit=<?php echo (int)$row['id']; ?>">Редактировать</a>
                    <a class="btn btn-del"
                       href="?delete=<?php echo (int)$row['id']; ?>"
                       onclick="return confirm('Удалить услугу?');">
                        Удалить
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>
</body>
</html>
