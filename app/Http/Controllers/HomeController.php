<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $allowedSorts = ['id', 'name', 'email', 'phone'];
        $allowedDirections = ['asc', 'desc'];

        $sort = $request->query('sort', 'id');
        $direction = $request->query('direction', 'asc');
        $perPage = $request->query('perPage', 10);

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'id';
        }
        
        if (!in_array($direction, $allowedDirections)) {
            $direction = 'asc';
        }

        $users = User::withTrashed()
                    ->orderBy($sort, $direction)
                    ->paginate($perPage)
                    ->withQueryString();

        return view('pages.home', compact('users', 'sort', 'direction', 'perPage'));
    }
}