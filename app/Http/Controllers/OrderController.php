<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Services\OrderService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;


class OrderController extends Controller
{

 use ApiResponseTrait;


  public function store(OrderRequest $request, OrderService $orderService)
{
    $order = $orderService->createOrder(
        $request->validated(),
        1
    );

    return $this->SuccessResponse(
        $order,
        'Order created successfully',
        201
    );
}




}