<?php

namespace App\Http\Controllers;

use App\Traits\CustomRequestables;
use App\Http\Requests\UnitRequest;
use App\Unit;

class UnitController extends Controller
{
    use CustomRequestables;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response(Unit::all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UnitRequest $request)
    {
        return response(
            Unit::create(
                $this->validated($request)
            )
        );
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function show(Unit $unit)
    {
        return response($unit);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function update(UnitRequest $request, Unit $unit)
    {
        return $unit->update($this->validated($request))
            ? response($unit)
            : abort(500, 'Not Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function destroy(Unit $unit)
    {
        return $unit->delete()
            ? response()->json(['deleted' => true])
            : abort(500, 'Not Destroyed');
    }

    /**
     * Topics related
     *
     * Find and return all the topics related to this unit
     *
     * @param \App\Unit $unit
     * @return \Illuminate\Http\Response
     **/
    public function topics(Unit $unit)
    {
        return response($unit->topics);
    }
}
