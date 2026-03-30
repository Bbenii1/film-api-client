<?php

namespace App\Views\Stars;

use App\Views\Components\CardComponent;

class ListView
{
    public static function render(array $stars): void
    {
        ?>
        <div class="page-header animate-in">
            <div>
                <h1>⭐ Stars</h1>
                <p>The talent that brings stories to life</p>
            </div>
        </div>

        <?php if (empty($stars)): ?>
            <div class="empty-state animate-in">
                <div class="icon">⭐</div>
                <p>No stars found.</p>
            </div>
        <?php else: ?>
            <div class="card-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
                <?php foreach ($stars as $star): ?>
                    <?php CardComponent::simpleCard('🌟', $star['name'] ?? 'Unknown', (int) ($star['id'] ?? 0)); ?>
                <?php endforeach; ?>
            </div>
        <?php endif;
    }
}
