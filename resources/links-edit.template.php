<?php require __DIR__ . '/partials/header.php'; ?>

<div class="max-w-3xl mx-auto">
    <h2 class="text-2xl font-semibold mb-4">Editar enlace</h2>

    <?php if (!empty($errors ?? [])): ?>
        <div class="mb-4 text-sm text-red-700">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="/links/update" class="space-y-4">
        <input type="hidden" name="id" value="<?= htmlspecialchars($link['id'], ENT_QUOTES, 'UTF-8'); ?>">

        <div>
            <label class="block text-sm font-medium">Título</label>
            <input name="title" value="<?= htmlspecialchars($link['title'], ENT_QUOTES, 'UTF-8'); ?>" class="mt-1 block w-full" required>
        </div>

        <div>
            <label class="block text-sm font-medium">URL</label>
            <input name="url" value="<?= htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8'); ?>" class="mt-1 block w-full" required>
        </div>

        <div>
            <label class="block text-sm font-medium">Descripción</label>
            <textarea name="description" class="mt-1 block w-full"><?= htmlspecialchars($link['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>

        <div class="flex items-center space-x-4">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white">Guardar</button>
            <a href="/links" class="text-sm text-gray-700">Cancelar</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
