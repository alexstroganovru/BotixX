<?php

namespace App\Http\Controllers;

class DevController extends Controller
{
    public function __invoke(): string
    {
        return 'dev';
    }
}
