<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCadetRequest;
use App\Http\Requests\UpdateCadetRequest;
use App\Http\Resources\CadetResource;
use App\Models\Cadet;

class CadetController extends Controller
{
    public function store(StoreCadetRequest $request)
    {
        $cadet = Cadet::create($request->validated());
        return new CadetResource($cadet);
    }

    public function index()
    {
        $cadets = Cadet::orderBy('sex', 'desc')
            ->orderby('last_name')
            ->paginate();
        return CadetResource::collection($cadets);
    }

    public function show(Cadet $cadet)
    {
        return new CadetResource($cadet);
    }

    public function update(Cadet $cadet, UpdateCadetRequest $request)
    {
        $cadet->update($request->validated());
        return new CadetResource($cadet);
    }

    public function delete(Cadet $cadet)
    {
        $cadet->delete();
    }
}
