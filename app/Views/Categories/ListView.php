<?php

namespace App\Views\Categories;

use App\Views\Components\CardComponent;

class ListView
{
    private static array $icons = ['🎭', '🚀', '💥', '❤️', '🔮', '😂', '🎵', '🏆', '🌍', '🎪', '🔬', '⚔️'];

    public static function render(array $categories): void
    {
        ?>
        <div class="page-header animate-in">
            <div>
                <h1>📁 Categories</h1>
                <p>Explore films by genre</p>
            </div>
        </div>

        <?php if (empty($categories)): ?>
            <div class="empty-state animate-in">
                <div class="icon">📁</div>
                <p>No categories found.</p>
            </div>
        <?php else: ?>
            <div class="card-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
                <?php foreach ($categories as $i => $cat): ?>
                    <?php CardComponent::simpleCard(
                        self::$icons[$i % count(self::$icons)],
                        $cat['name'] ?? 'Unknown',
                        (int) ($cat['id'] ?? 0)
                    ); ?>
                <?php endforeach; ?>
            </div>
        <?php endif;
    }
}
