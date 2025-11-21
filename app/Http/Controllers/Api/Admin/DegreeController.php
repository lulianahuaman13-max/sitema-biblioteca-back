<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Degree;
use App\Http\Requests\DegreeRequest;

class DegreeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Degree::orderBy('id', 'DESC')->get();

        return [
            'data' => $data
        ];
    }

    public function indexFilter()
    {
        $data = Degree::where('state', 1)->get();

        return [
            'data' => $data
        ];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(DegreeRequest $request)
    {
        $data = Degree::create($request->validated());

        return [
            'data' => $data,
            'message' => 'Grado registrado correctamente.'
        ];
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(DegreeRequest $request, $id)
    {
        $data = Degree::find($id);
        $data->update($request->validated());

        return [
            'data' => $data,
            'message' => 'Grado actualizado con éxito.'
        ];
    }

    public function updateState(Request $request, $id)
    {
        $data = Degree::find($id);
        $data->state = $request->state;
        $data->save();

        return [
            'data' => $data,
            'message' => 'Estado del grado actualizado con éxito.'
        ];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = Degree::find($id);
        $data->delete();

        return response()->json([
            'message' => 'Grado eliminado con éxito.'
        ], 200);   
    }
}
