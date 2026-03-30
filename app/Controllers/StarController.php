<?php

namespace App\Controllers;

use App\Views\Stars\ListView;

class StarController extends BaseController
{
    /** GET /stars */
    public function index(): void
    {
        $response = $this->api->get('/stars');
        $stars = $response['data'] ?? [];

        $this->view('Stars', function () use ($stars) {
            ListView::render($stars);
        });
    }
}
