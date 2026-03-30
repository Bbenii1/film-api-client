<?php

namespace App\Views\Layout;

class MenuView
{
    public static function render(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $user = $_SESSION['logged_in_user'] ?? null;

        $links = [
            '/' => ['🎞️ Films', '/films'],
            '/directors' => ['🎬 Directors', '/directors'],
            '/categories' => ['📁 Categories', '/categories'],
            '/stars' => ['⭐ Stars', '/stars'],
        ];
        ?>
        <nav class="navbar">
            <div class="container">
                <a href="/" class="navbar-brand">🎬 Films</a>

                <ul class="navbar-nav">
                    <?php foreach ($links as $path => [$label, $href]): ?>
                        <li>
                            <a href="<?= $href ?>" class="<?= self::isActive($uri, $href) ? 'active' : '' ?>">
                                <?= $label ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="navbar-actions">
                    <?php if ($user): ?>
                        <span class="user-badge">
                            <?= htmlspecialchars($user) ?>
                        </span>
                        <form method="POST" action="/logout" style="display:inline">
                            <button type="submit" class="btn btn-ghost btn-sm">Logout</button>
                        </form>
                    <?php else: ?>
                        <a href="/login" class="btn btn-primary btn-sm">🔑 Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
        <?php
    }

    private static function isActive(string $uri, string $href): bool
    {
        if ($href === '/films') {
            return $uri === '/' || $uri === '/films' || str_starts_with($uri, '/films');
        }
        return str_starts_with($uri, $href);
    }
}
