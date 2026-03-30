<?php

namespace App\Controllers;

use App\Views\Categories\ListView;

class CategoryController extends BaseController
{
    /** GET /categories */
    public function index(): void
    {
        $response = $this->api->get('/categories');
        $categories = $response['data'] ?? [];

        $this->view('Categories', function () use ($categories) {
            ListView::render($categories);
        });
    }
}
