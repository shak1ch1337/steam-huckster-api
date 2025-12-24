<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InventotyController;


Route::post("/users/signin", [UserController::class, "signin"]);
Route::post("/users/login", [UserController::class, "login"]);
Route::middleware("auth:sanctum")->get("/users/myinfo", [UserController::class, "myInfo"]);
Route::middleware("auth:sanctum")->post("/users/exit", [UserController::class, "logout"]);

//  Admin routers

Route::middleware("auth:sanctum")->get("/users", [AdminController::class, "index"]);
Route::middleware("auth:sanctum")->get("/users/{user}", [AdminController::class, "show"]);
Route::middleware("auth:sanctum")->delete("/users/{user}", [AdminController::class, "destroy"]);


//  Inventory

Route::middleware("auth:sanctum")->get("/inventory", [InventotyController::class, "index"]);
Route::middleware("auth:sanctum")->post("/inventory", [InventotyController::class, "create"]);
Route::middleware("auth:sanctum")->get("/inventory/{item}", [InventotyController::class, "show"]);
Route::middleware("auth:sanctum")->patch("/inventory/{item}", [InventotyController::class, "update"]);