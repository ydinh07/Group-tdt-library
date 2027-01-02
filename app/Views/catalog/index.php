<section class="intro">
    <h1>Search the Book Catalog</h1>
    <p>Find your favorite books and start your reading journey!</p>
    <form class="search">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" name="q" placeholder="Search books by title, author...">
        <button type="submit">Search</button>
    </form>
    <div class="genres">
        <?php foreach (['All Genres', 'Fiction', 'Romance', 'Fantasy', 'Self-Help', 'History', 'More'] as $i => $genre): ?>
            <button type="button" class="<?= $i === 0 ? 'active' : '' ?>"><?= $genre ?><?php if ($genre === 'All Genres' || $genre === 'More'): ?> <i class="fa-solid fa-chevron-down"></i><?php endif; ?></button>
        <?php endforeach; ?>
    </div>
</section>

<section class="books">
    <?php foreach ($books as $i => [$name, $category, $available, $total]): ?>
        <article class="book">
            <?php $file = sprintf('/public/assets/images/covers/book_%02d.jpg', $i + 1); ?>
            <?php if (is_file(BASE_PATH . $file)): ?>
                <img class="cover" src="<?= htmlspecialchars(BASE_URL . $file, ENT_QUOTES, 'UTF-8') ?>" alt="">
            <?php else: ?>
                <div class="cover"><i class="fa-solid fa-book"></i><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <div class="info">
                <h2><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h2>
                <span class="tag"><?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="<?= $available === 0 ? 'empty' : '' ?>"><?= (int) $available ?> / <?= (int) $total ?></span>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<div class="pages">
    <button><i class="fa-solid fa-chevron-left"></i></button><button class="active">1</button><button>2</button><button>3</button><button><i class="fa-solid fa-chevron-right"></i></button>
</div>
