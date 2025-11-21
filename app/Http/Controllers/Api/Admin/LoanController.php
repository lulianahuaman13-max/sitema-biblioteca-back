<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Book;
use App\Http\Requests\LoanRequest;
use App\Http\Resources\LoanCollection;
use App\Http\Resources\LoanReportCollection;
use Carbon\Carbon;

class LoanController extends Controller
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
        $query = Loan::query();

        if ($request->book_id > 0) {
            $query->where('book_id', $request->book_id);
        }
        if ($request->student_id > 0) {
            $query->where('student_id', $request->student_id);
        }
        if (!($request->book_id > 0 || $request->student_id > 0)) {
            $query->whereBetween('created_at', [
                $request->start,
                $request->end . ' 23:59:59'
            ]);
        }

        $data = $query->orderByDesc('id')->get();

        return new LoanCollection($data);
    }

    public function report(Request $request)
    {
        $data = Loan::whereBetween('created_at', [
            $request->start,
            $request->end . ' 23:59:59'
        ])
        ->when($request->book_id > 0, function ($query) use ($request) {
            return $query->where('book_id', $request->book_id);
        })
        ->when($request->student_id > 0, function ($query) use ($request) {
            return $query->where('student_id', $request->student_id);
        })
        ->orderByDesc('id')->get();

        return new LoanReportCollection($data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(LoanRequest $request)
    {
        $data = Loan::create($request->validated());
        $data->book;
        $data->student;

        $book = Book::find($request->book_id);
        $book->quantity = $book->quantity - $request->quantity;
        $book->save();

        return [
            'data' => $data,
            'book' => $book,
            'message' => 'Préstamo registrado correctamente.'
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
    public function update(LoanRequest $request, $id)
    {
        $data = Loan::find($id);

        $fecha1 = Carbon::parse($request->return_date);
        $fecha2 = Carbon::parse($data->return_date);

        if ($fecha1->gt($fecha2) && $data->state == 2) { 
            $data->state = 0;
            $data->save();  
        }

        $data->update($request->validated());
        $data->book;
        $data->student;

        return [
            'data' => $data,
            'message' => 'Préstamo actualizado con éxito.'
        ];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // Recibir libro
    public function destroy($id)
    {
        $data = Loan::find($id);
        $data->state = 1;
        $data->save();
        $data->book;
        $data->student;

        $book = Book::find($data->book_id);
        $book->quantity = $book->quantity + $data->quantity;
        $book->save();

        return [
            'data' => $data,
            'book' => $book,
            'message' => 'Préstamo recibito correctamente.'
        ];
    }
}
