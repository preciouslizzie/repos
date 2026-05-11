<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Contracts\CategoryRepositoryInterface;


class categorycontroller extends Controller
{
    public function index(CategoryRepositoryInterface $repo)
    {
        return $repo->all();
    }
}
