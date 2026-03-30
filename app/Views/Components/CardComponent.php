<?php

namespace App\Views\Components;

class CardComponent
{
    /**
     * Render a film card for the grid.
     */
    public static function filmCard(array $film): void
    {
        $title = htmlspecialchars($film['title'] ?? '');
        $year = htmlspecialchars($film['release_year'] ?? '—');
        $age = htmlspecialchars($film['age_restriction'] ?? 'N/A');
        $cover = htmlspecialchars($film['cover_url'] ?? '');
        $desc = htmlspecialchars($film['description'] ?? '');
        $lang = htmlspecialchars($film['language'] ?? '');
        $sub = (int) ($film['subtitle'] ?? 0);
        $id = (int) ($film['id'] ?? 0);
        $totalR = ($film['star_1'] ?? 0) + ($film['star_2'] ?? 0) + ($film['star_3'] ?? 0) + ($film['star_4'] ?? 0) + ($film['star_5'] ?? 0);
        ?>
        <a href="/films/<?= $id ?>" class="card animate-in" id="film-card-<?= $id ?>">
            <div class="card-image">
                <?php if ($cover): ?>
                    <img src="<?= $cover ?>" alt="<?= $title ?>" loading="lazy">
                <?php else: ?>
                    <div class="no-cover">🎬</div>
                <?php endif; ?>
                <span class="badge">
                    <?= $age ?>
                </span>
            </div>
            <div class="card-body">
                <h3>
                    <?= $title ?>
                </h3>
                <div class="meta">
                    <span>📅
                        <?= $year ?>
                    </span>
                    <?php if ($lang): ?><span>🌐
                            <?= $lang ?>
                        </span>
                    <?php endif; ?>
                    <?php if ($sub): ?><span>💬 Sub</span>
                    <?php endif; ?>
                </div>
                <?php if ($desc): ?>
                    <div class="description">
                        <?= $desc ?>
                    </div>
                <?php endif; ?>
                <?php if ($totalR > 0):
                    $avg = (1 * $film['star_1'] + 2 * $film['star_2'] + 3 * $film['star_3'] + 4 * $film['star_4'] + 5 * $film['star_5']) / $totalR;
                    ?>
                    <div class="star-ratings">
                        <?php for ($s = 1; $s <= 5; $s++): ?>
                            <span class="star <?= $s <= round($avg) ? 'filled' : '' ?>">★</span>
                        <?php endfor; ?>
                        <span class="count">
                            <?= $totalR ?>
                        </span>
                    </div>
                <?php endif; ?>
            </div>
        </a>
        <?php
    }

    /**
     * Render a person card (director).
     */
    public static function personCard(string $name, string $bio = ''): void
    {
        ?>
        <div class="card person-card animate-in">
            <div class="person-name">
                <?= htmlspecialchars($name) ?>
            </div>
            <?php if ($bio): ?>
                <div class="person-bio">
                    <?= htmlspecialchars($bio) ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Render a simple icon card (category / star).
     */
    public static function simpleCard(string $icon, string $name, int $id): void
    {
        ?>
        <div class="card simple-card animate-in">
            <div class="icon-circle">
                <?= $icon ?>
            </div>
            <h3>
                <?= htmlspecialchars($name) ?>
            </h3>
            <span class="id-badge">#
                <?= $id ?>
            </span>
        </div>
        <?php
    }
}
