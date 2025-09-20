<?php
require_once 'classloader.php';
require_once 'classes/Category.php';

if (!$userObj->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

if (!$userObj->isAdmin()) {
    header("Location: ../writer/index.php");
    exit;
}

$catObj = new Category();

if (isset($_POST['addCategoryBtn'])) {
    $catObj->addCategory($_POST['category_name']);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
if (isset($_POST['deleteCategoryBtn'])) {
    $catObj->deleteCategory($_POST['category_id']);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$categories = $catObj->getCategories();
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Categories</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: url("https://img.freepik.com/free-vector/blank-white-notepaper-design-vector_53876-161340.jpg") repeat;
            background-size: auto;
            background-position: center;
        }

        h1,
        h2,
        h3 {
            font-family: 'Fredoka One', cursive;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">

    <?php include 'includes/navbar.php'; ?>

    <main class="flex-grow max-w-4xl mx-auto px-6 py-16">
        <h2 class="text-4xl text-[#5C3D2E] font-bold mb-10 text-center drop-shadow-md">Manage Categories</h2>

        <!-- Add Category Form -->
        <form method="POST" class="flex gap-4 mb-10">
            <input type="text" name="category_name" placeholder="New Category" required
                class="flex-grow border-2 border-[#5C3D2E] rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400" />
            <button type="submit" name="addCategoryBtn"
                class="bg-orange-500 hover:bg-orange-600 text-white font-bold px-6 rounded-lg transition">
                Add
            </button>
        </form>

        <!-- Categories List -->
        <ul class="space-y-4">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                    <li class="flex justify-between items-center bg-[#FFE066] border-4 border-[#5C3D2E] rounded-2xl px-6 py-4 shadow-md">
                        <span class="text-[#5C3D2E] font-semibold text-lg"><?= htmlspecialchars($cat['name']); ?></span>
                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
                            <input type="hidden" name="category_id" value="<?= $cat['category_id']; ?>" />
                            <button type="submit" name="deleteCategoryBtn"
                                class="btn btn-delete bg-red-500 hover:bg-red-600 text-white font-bold px-4 py-2 rounded-lg transition">
                                Delete
                            </button>
                        </form>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-gray-700">No categories found.</p>
            <?php endif; ?>
        </ul>
    </main>

    <footer class="bg-[#5C3D2E] text-white text-center py-4 mt-auto">
        <p>&copy; <?php echo date("Y"); ?> School Publication. All Rights Reserved.</p>
    </footer>

</body>

</html>