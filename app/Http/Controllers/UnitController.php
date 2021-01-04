<?php

namespace App\Http\Controllers;

use App\Traits\ResponseStandardization;
use App\Traits\CustomRequestables;
use App\Http\Requests\UnitRequest;
use App\Unit;

use const App\Traits\deleteError;
use const App\Traits\updateError;

class UnitController extends Controller
{
    use CustomRequestables;
    use ResponseStandardization;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return $this->successResponse(Unit::all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UnitRequest $request)
    {
        return $this->successResponse(Unit::create(
            $this->validated($request)
        ));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function show(Unit $unit)
    {
        return $this->successResponse($unit);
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
        return $this->conditionalResponse(
            $unit->update($this->validated($request)),
            $unit,
            updateError
        );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function destroy(Unit $unit)
    {
        return $this->conditionalResponse(
            $unit->delete(),
            $unit,
            deleteError
        );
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
        return $this->successResponse($unit->topics);
    }
}
