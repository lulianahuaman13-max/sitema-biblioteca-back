<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Http\Requests\StudentRequest;
use App\Http\Requests\StudentUpdateRequest;
use App\Http\Resources\StudentCollection;

class StudentController extends Controller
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
    public function index(Request $request)
    {
        $data = Student::when($request->degree_id > 0, function ($query) use ($request) {
            return $query->where('degree_id', $request->degree_id);
        })
        ->when($request->section_id > 0, function ($query) use ($request) {
            return $query->where('section_id', $request->section_id);
        })
        ->orderBy('id', 'DESC')->get();

        return new StudentCollection($data);
    }

    public function indexFilter()
    {
        $data = Student::where('state', 1)->get();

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
    public function store(StudentRequest $request)
    {
        $data = Student::create($request->validated());
        $data->typeStudent;
        $data->degree;
        $data->section;

        return [
            'data' => $data,
            'message' => 'Estudiante registrado correctamente.'
        ];
    }

    public function storeExcel(Request $request)
    {
        $rowDuplicates = [];

        foreach($request->rows as $item) {
            $itemDni = Student::where('dni', $item['dni'])->first();

            if($itemDni) {
                $rowDuplicates[] = $item;
            }
            else {
                $data = Student::create([
                    'type_student_id' => 1,
                    'degree_id' => $item['degree_id'],
                    'section_id' => $item['section_id'],
                    'dni' => $item['dni'],
                    'name' => $item['name'],
                    'last_name' => $item['last_name'],
                    'address' => $item['address'],
                    'email' => $item['email'],
                    'phone' => $item['phone'],
                ]);
            }
        }

        return [
            'rowDuplicates' => $rowDuplicates,
            'message' => 'Estudiantes registrados correctamente.'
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
    public function update(StudentUpdateRequest $request, $id)
    {
        $data = Student::find($id);
        $data->update($request->validated());
        $data->typeStudent;
        $data->degree;
        $data->section;
        
        return [
            'data' => $data,
            'message' => 'Estudiante actualizado con éxito.'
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
        $data = Student::find($id);
        $data->delete();

        return response()->json([
            'message' => 'Estudiante eliminado con éxito.'
        ], 200);   
    }
}
