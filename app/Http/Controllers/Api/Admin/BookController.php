<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Requests\BookRequest;
use App\Http\Resources\BookCollection;

class BookController extends Controller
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
        $data = Book::orderBy('id', 'DESC')->get();

        return new BookCollection($data);
    }

    public function indexFilter()
    {
        $data = Book::where('state', 1)->get();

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
    public function store(BookRequest $request)
    {
        $data = Book::create($request->validated());
        $data->matter;
        $data->author;
        $data->editorial;

        if ($request->file('image')) {
            $file = $request->file('image');
            $path = public_path() . '/images/book/';
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->move($path,  $fileName);
            $destinationPath = '/images/book/' . $fileName;

            $data->fill(['image' => $destinationPath])->save();
        } 

        return [
            'data' => $data,
            'message' => 'Libro registrado correctamente.'
        ];
    }

    public function storeExcel(Request $request)
    {
        $rowDuplicates = [];

        foreach($request->rows as $item) {
            $itemName = Book::where('name', $item['name'])->first();

            if($itemName) {
                $rowDuplicates[] = $item;
            }
            else {
                $data = Book::create([
                    'matter_id' => $item['matter_id'],
                    'author_id' => $item['author_id'],
                    'editorial_id' => $item['editorial_id'],
                    'name' => $item['name'],
                    'quantity' => $item['quantity'],
                    'year_publication' => $item['year_publication'],
                    'page_number' => $item['page_number'],
                    'description' => $item['description'],
                ]);
            }
        }

        return [
            'rowDuplicates' => $rowDuplicates,
            'message' => 'Libros registrados correctamente.'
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
    public function update(BookRequest $request, $id)
    {
        $data = Book::find($id);
        $data->update($request->validated());
        $data->matter;
        $data->author;
        $data->editorial;

        if ($request->file('image')) {
            $file = $request->file('image');
            $path = public_path() . '/images/book/';
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->move($path,  $fileName);
            $destinationPath = '/images/book/' . $fileName;

            $pathOld = public_path() . $data->image;
            if ($data->image && file_exists($pathOld)) {
                unlink($pathOld);
            }

            $data->fill(['image' => $destinationPath])->save();
        } 
        
        return [
            'data' => $data,
            'message' => 'Libro actualizado con éxito.'
        ];
    }

    public function updateState(Request $request, $id)
    {
        $data = Book::find($id);
        $data->state = $request->state;
        $data->save();

        return [
            'data' => $data,
            'message' => 'Estado del libro actualizado con éxito.'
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
        $data = Book::find($id);
        $data->delete();

        $pathOld = public_path() . $data->image;
        if ($data->image && file_exists($pathOld)) {
            unlink($pathOld);
        }

        return response()->json([
            'message' => 'Libro eliminado con éxito.'
        ], 200);   
    }
}
