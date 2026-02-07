   <?php require __DIR__ . '/partials/header.php'; ?>
   <div class="border-b border-gray-200 pb-8 mb-8">
      <h2 class="text-4xl font-semibold text-gray-900 sm:text-5xl">Mis proyectos recientes</h2>

      <p class="text-lg text-gray-600 w-full max-w-4xl">
         Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque suscipit qui necessitatibus officiis soluta voluptatum numquam a aperiam quasi nemo quas ullam eaque, optio modi nam ut odit dolore. Impedit.
      </p>
   </div>

   <div class="grid grid-cols-1 lg:grid-cols-3 gap-x-8 gap-y-16">

      <!-- foreach -->
      <?php foreach ($links as $link): ?>
         <article>
            <h3 class="text-lg font-semibold text-gray-900 hover:text-gray-600">
               <a href="<?= $link['url']; ?>" target="_blank" rel="noopener noreferrer">
                  <?= htmlspecialchars($link['title'], ENT_QUOTES, 'UTF-8'); ?>
               </a>
            </h3>

            <p class="mt-2 text-sm text-gray-600"><?= htmlspecialchars($link['description'], ENT_QUOTES, 'UTF-8'); ?></p>

            <div class="mt-4 flex items-center space-x-4">
                <a href="/links/edit?id=<?= urlencode($link['id']); ?>" class="text-sm font-medium text-blue-600">Editar</a>

                <form method="POST" action="/links/delete" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este enlace?');">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($link['id'], ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" class="text-sm font-medium text-red-600">Eliminar</button>
                </form>
            </div>
         </article>
      <?php endforeach; ?>
      <!-- endforeach -->

   </div>
   <div class="my-16">
    <a href="/links/create" class="text-sm font-semibold text-gray-900">
        Registrar &rarr;
    </a>
   </div>
   <?php require __DIR__ . '/partials/footer.php'; ?>