<?php

namespace App\Views\Films;

use App\Views\Components\CardComponent;

class ListView
{
    public static function render(array $films, bool $isLoggedIn): void
    {
        ?>
        <div class="page-header animate-in">
            <div>
                <h1>🎞️ Films</h1>
                <p>Browse our collection of films</p>
            </div>
            <?php if ($isLoggedIn): ?>
                <a href="/films/create" class="btn btn-primary">+ Add Film</a>
            <?php endif; ?>
        </div>

        <?php if (empty($films)): ?>
            <div class="empty-state animate-in">
                <div class="icon">🎬</div>
                <p>No films found. Be the first to add one!</p>
            </div>
        <?php else: ?>
            <div class="card-grid">
                <?php foreach ($films as $film): ?>
                    <?php CardComponent::filmCard($film); ?>
                <?php endforeach; ?>
            </div>
        <?php endif;
    }
}
