<?php

namespace App\Http\Controllers;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\ModelNotFoundException; // for handling not found exceptions
use Illuminate\Validation\ValidationException; // for handling validation exceptions


class UserController extends Controller
{
    public function __construct()
    {
        // examples:
 
        //$this->middleware('admin')->only(['create']);
        //$this->middleware(['role_or_permission:admin|users.create']);
        // or with specific guard
        //$this->middleware(['role_or_permission:manager|edit articles,api']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //dd($request->user());
        return Inertia::render("Users/Index", [
            "users" => User::with('roles')->get() // Eager load roles
            //"users" => User::all()
        ]);
    } 

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render("Users/Create"
        , [ "roles" => Role::pluck('name')->all(), ]
    );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         try {

            $request->validate([
                "name" => "required|string|max:255",
                "email" => "required|string|max:255",
                "password" => "required|string|min:8"
            ]);
        
            $user = User::create([
                "name" => $request->name,
                "email" => $request->email,
                "password" => Hash::make($request->password)
            ]);

            $user->syncRoles($request->role ?? []);

            return to_route("users.index");

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }   
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        $user = User::find($id);
        return Inertia::render("Users/Show", [
            "user" => $user,    
            "roles" => Role::pluck('name')->all(),
            'userRoles' => $user->roles()->pluck('name')->all(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::find($id);
        return Inertia::render("Users/Edit", [
            "user" => $user,    
            "roles" => Role::pluck('name')->all(),
            'userRoles' => $user->roles()->pluck('name')->all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //dd($request->all());
        $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|string|max:255",
            //"password" => "required|string|min:8"
        ]);

        $user = User::findOrFail($id);
        $user->update([
            "name" => $request->name,
            "email" => $request->email,
            //"password" => Hash::make($request->password)
        ]);

        if($request->filled('password')){
            $user->update([
                "password" => Hash::make($request->password)
            ]);
        }

        $user->save();

        $user->syncRoles($request->role ?? []);

        return to_route("users.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Verificação de segurança:
        $user = User::findOrFail($id);
        if (!$user) {
            return redirect()->back()->with('error', 'Usuário não encontrado.');
        }
        
        try {
            // 1. EXCLUIR o modelo
            $user->delete();

            // 2. REDIRECIONAR para a rota de índice
            // O método index() deve ser o responsável por carregar a lista atualizada
            return redirect()->route('users.index'); 
            
        } catch (\Exception $e) {
            // Logar o erro se a exclusão falhar no banco de dados
            \Log::error("Erro ao excluir usuário: " . $e->getMessage());
            
            // Em caso de erro do servidor, redireciona de volta com uma mensagem de erro
            return redirect()->back()->with('error', 'Erro interno do servidor.');
        }
    }
}
