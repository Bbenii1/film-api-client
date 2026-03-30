<?php

namespace App\Views\Films;

class DetailView
{
    public static function render(array $film, bool $isLoggedIn): void
    {
        $totalR = ($film['star_1'] ?? 0) + ($film['star_2'] ?? 0) + ($film['star_3'] ?? 0) + ($film['star_4'] ?? 0) + ($film['star_5'] ?? 0);
        $maxR = max(1, max($film['star_1'] ?? 0, $film['star_2'] ?? 0, $film['star_3'] ?? 0, $film['star_4'] ?? 0, $film['star_5'] ?? 0));
        ?>
        <div class="page-header animate-in">
            <a href="/films" class="btn btn-ghost btn-sm">← Back to Films</a>
        </div>

        <div class="detail-layout animate-in" style="animation-delay:.05s">
            <div class="detail-poster">
                <?php if (!empty($film['cover_url'])): ?>
                    <img src="<?= htmlspecialchars($film['cover_url']) ?>" alt="<?= htmlspecialchars($film['title']) ?>">
                <?php else: ?>
                    <div class="no-cover" style="aspect-ratio:2/3">🎬</div>
                <?php endif; ?>
            </div>

            <div class="detail-content">
                <h1>
                    <?= htmlspecialchars($film['title']) ?>
                </h1>

                <div class="detail-meta">
                    <span class="tag">📅
                        <?= htmlspecialchars($film['release_year'] ?? '—') ?>
                    </span>
                    <span class="tag">🔞
                        <?= htmlspecialchars($film['age_restriction'] ?? 'N/A') ?>
                    </span>
                    <?php if (!empty($film['language'])): ?>
                        <span class="tag">🌐
                            <?= strtoupper(htmlspecialchars($film['language'])) ?>
                        </span>
                    <?php endif; ?>
                    <?php if ($film['subtitle'] ?? false): ?>
                        <span class="tag">💬 Subtitled</span>
                    <?php endif; ?>
                </div>

                <div class="detail-description">
                    <?= nl2br(htmlspecialchars($film['description'] ?? '')) ?>
                </div>

                <?php if ($totalR > 0): ?>
                    <div class="rating-bar">
                        <h4>Ratings (
                            <?= $totalR ?> total)
                        </h4>
                        <?php for ($s = 5; $s >= 1; $s--):
                            $count = $film["star_$s"] ?? 0;
                            $pct = ($count / $maxR) * 100;
                            ?>
                            <div class="rating-row">
                                <span class="label">
                                    <?= $s ?> ★
                                </span>
                                <div class="bar">
                                    <div class="fill" style="width:<?= $pct ?>%"></div>
                                </div>
                                <span class="value">
                                    <?= $count ?>
                                </span>
                            </div>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>

                <?php if ($isLoggedIn): ?>
                    <div class="detail-actions">
                        <a href="/films/<?= $film['id'] ?>/edit" class="btn btn-secondary">✏️ Edit</a>
                        <form method="POST" action="/films/<?= $film['id'] ?>/delete" style="display:inline"
                            onsubmit="return confirm('Delete this film?')">
                            <button type="submit" class="btn btn-danger">🗑️ Delete</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}
