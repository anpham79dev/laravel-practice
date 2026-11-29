<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexRentalItemRequest;
use App\Http\Requests\StoreRentalItemRequest;
use App\Http\Resources\RentalItemResource;
use App\Models\RentalItem;
use App\Models\Shop;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RentalItemController extends Controller
{
    public function index(IndexRentalItemRequest $request, Shop $shop): AnonymousResourceCollection
    {
        $params = $request->validated();

        $rentalItems = $shop->rentalItems()
            ->orderByDesc('id')
            ->paginate($params['per_page'] ?? PAGINATION_PER_PAGE_DEFAULT)
            ->withQueryString();

        return RentalItemResource::collection($rentalItems);
    }
}
