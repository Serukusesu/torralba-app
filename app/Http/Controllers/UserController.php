<?php


namespace App\Http\Controllers;


use App\Services\UserService;
use Illuminate\Http\Request;


class UserController extends Controller
{
    //
    public function show() {
        $users = [
            [
                'name' => 'Monkey D. Luffy',
                'gender' => 'Male'
            ],
            [
                'name' => 'Cat Burglar Nami',
                'gender' => 'Female'
            ],
            [
                'name' => 'Roronoa Zoro',
                'gender' => 'Male'
            ],
            [
                'name' => 'Tony Tony Chopper',
                'gender' => 'Male'
            ]
    ];
    return response()->json($users);
}
    public function index(UserService $userService) {
        return $userService->listUsers();
    }
}
