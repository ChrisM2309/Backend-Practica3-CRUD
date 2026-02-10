<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Http\Resources\UserResource;
use Illuminate\Database\Eloquent\Attributes\UseResource;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // si se pasa el parametro trashed, se buscan los soft deleted 

        $trashed = $request->boolean('trashed') || $request->boolean('is_trashed');
        // metodo para devolver informacion de un recurso 
        $users = User::query()
            ->when($trashed, fn($query) => $query->onlyTrashed())
            ->when($request->has('email'), function ($query) {
                $query->where('email', 'like', '%' . request()->input('email') . '%');
            })
            -> when(
                $request->has('username'),
                fn ($query) => $query->orWhere('username', 'like', '%' . request()->input('username') . '%')
            )
            ->get();

        return UserResource::collection($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Str::random(8);

        // validacion, regla de negocio, si no hay fecha, entonces se le agrega la actua l

        if (empty($data['hiring_date'])) {
            $data['hiring_date'] = Carbon::today()->toDateString();
        }

        $user = User::create($data);

        return response()->json(UserResource::make($user), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // recibe un usuario de laravel
        return UserResource::make($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        // validaciones de datos
        $data = $request->validated();
        $user -> update($data); 
        return UserResource::make($user); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(["message" => "El usuario ha sido eliminado correctamente"]);    
    }

    /** 
     * Nueva funcion, para restaurar 
     */

    public function restore($id){
        $user = User::onlyTrashed()->find($id);

        if (!$user) {
            return response()->json(["message" => "Este usuario no fue encontrado o no está eliminado"], 404);
        }

        $user->restore();

        return response()->json(["message" => "El usuario ha sido restaurado"], 200);
    }
}
