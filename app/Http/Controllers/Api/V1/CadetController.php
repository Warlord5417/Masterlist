<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCadetRequest;
use App\Http\Resources\CadetResource;
use App\Models\Cadet;

class CadetController extends Controller
{
    public function store(StoreCadetRequest $request)
    {
        $cadet = Cadet::create($request->validated());
        return new CadetResource($cadet);
    }
}
