<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\UserCollection;
use Hash;

class UserController extends Controller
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
        $data = User::orderBy('id', 'DESC')->get();

        return new UserCollection($data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validate = $this->validate($request, [
            'role_id' => 'required',
            'name' => 'required',
            'user' => 'required|unique:users,user',
            'password' => 'required',
        ], [
            'user.unique' => 'El Usuario ya ha sido registrado.',
        ]);

        $user = User::create([
            'role_id' => $request->role_id,
            'name' => $request->name,
            'user' => $request->user,
            'password' => bcrypt($request->password),
        ]);

        $user->role;

        return [
            'data' => $user,
            'message' => 'Usuario registrado con éxito.'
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
    public function update(Request $request, $id)
    {
        $validate = $this->validate($request, [
            'role_id' => 'required',
            'name' => 'required',
        ]);

        $user = User::find($id);
        $user->role_id = $request->role_id;
        $user->name = $request->name;
        $user->save();
        
        $user->role;

        return [
            'data' => $user,
            'message' => 'Usuario actualizado con éxito.'
        ];
    }

    public function updateState(Request $request, $id)
    {
        $user = User::find($id);
        $user->state = $request->state;
        $user->save();

        return [
            'data' => $user,
            'message' => 'Estado del usuario actualizado con éxito.'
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
        //
    }

    public function resetPassword($id)
    {
        $user = User::find($id);
        $user->password = Hash::make($user->user);
        $user->save();

        return response()->json([
            'message' => 'Contraseña restablecida correctamente.'
        ]);
    }
}