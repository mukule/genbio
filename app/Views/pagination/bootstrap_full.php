<ul class="pagination justify-content-center">
    <?php
        $links      = $pager->links();
        $totalPages = count($links);
        $window     = 2;

        $currentPage = 1;
        foreach ($links as $link) {
            if ($link['active']) {
                $currentPage = (int) $link['title'];
                break;
            }
        }

        $prevLink = null;
        $nextLink = null;
        foreach ($links as $link) {
            $p = (int) $link['title'];
            if ($p === $currentPage - 1) $prevLink = $link['uri'];
            if ($p === $currentPage + 1) $nextLink = $link['uri'];
        }
    ?>

    <?php if ($prevLink): ?>
        <li class="page-item">
            <a class="page-link" href="<?= $prevLink ?>">Prev</a>
        </li>
    <?php endif; ?>

    <?php foreach ($links as $link):
        $page = (int) $link['title'];

        $showPage = $page <= 2
            || $page >= $totalPages - 1
            || abs($page - $currentPage) <= $window;

        if (!$showPage) continue;

        if ($page === 3 && $currentPage > $window + 2): ?>
            <li class="page-item disabled">
                <span class="page-link">…</span>
            </li>
        <?php endif; ?>

        <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
            <a class="page-link" href="<?= $link['uri'] ?>"><?= $link['title'] ?></a>
        </li>

        <?php if ($page === $totalPages - 2 && $currentPage < $totalPages - $window - 1): ?>
            <li class="page-item disabled">
                <span class="page-link">…</span>
            </li>
        <?php endif; ?>

    <?php endforeach; ?>

    <?php if ($nextLink): ?>
        <li class="page-item">
            <a class="page-link" href="<?= $nextLink ?>">Next</a>
        </li>
    <?php endif; ?>
</ul>