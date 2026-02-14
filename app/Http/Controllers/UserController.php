<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('users.index');
    }

    /**
     * Muestra el formulario de creación con la lista de países.
     */
    public function create()
    {
        $countries = Country::all();
        return view('users.create', compact('countries'));
    }

    /**
     * Almacena un nuevo usuario con validaciones según requerimientos.
     * La contraseña se encripta y se asigna is_admin = false.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'cedula' => 'required|string|max:11|unique:users,cedula',
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()->symbols()],
            'celular' => 'nullable|digits:10',
            'fecha_nacimiento' => 'required|date|before:18 years ago',
            'city_id' => 'required|exists:cities,id',
        ], [
            'fecha_nacimiento.before' => 'Debe ser mayor de 18 años.',
            'password.confirmed' => 'La verificación de contraseña no coincide.',
            'password.letters' => 'La contraseña debe contener al menos una letra.',
            'password.mixed' => 'La contraseña debe contener mayúsculas y minúsculas.',
            'password.numbers' => 'La contraseña debe contener al menos un número.',
            'password.symbols' => 'La contraseña debe contener al menos un carácter especial.',
        ]);

        $user = User::create([
            'user_id' => $request->user_id,
            'cedula' => $request->cedula,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'celular' => $request->celular,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'city_id' => $request->city_id,
            'is_admin' => false, // por defecto no admin
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $countries = Country::all();
        $states = State::where('country_id', $user->city->state->country_id ?? 0)->get();
        $cities = City::where('state_id', $user->city->state_id ?? 0)->get();
        return view('users.edit', compact('user', 'countries', 'states', 'cities'));
    }

    /**
     * Actualiza usuario excepto email y cédula (no editables).
     * Si se envía nueva contraseña, se valida y encripta.
     */
    public function update(Request $request, User $user)
    {
        $rules = [
            'user_id' => 'required|integer',
            'name' => 'required|string|max:100',
            'celular' => 'nullable|digits:10',
            'fecha_nacimiento' => 'required|date|before:18 years ago',
            'city_id' => 'required|exists:cities,id',
        ];
        
        // Si se envía nueva contraseña, validarla
        if ($request->filled('password')) {
            $rules['password'] = ['confirmed', Password::min(8)->letters()->mixedCase()->numbers()->symbols()];
        }

        $request->validate($rules, [
            'fecha_nacimiento.before' => 'Debe ser mayor de 18 años.',
        ]);

        $data = $request->except(['email', 'cedula', 'password']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Usuario actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user){
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Usuario eliminado.');
    }

    // Métodos AJAX para selects anidados
    public function getEstados($pais_id){
        $estados = State::where('country_id', $pais_id)->get();
        return response()->json($estados);
    }
    public function getCiudades($estado_id){
        $ciudades = City::where('state_id', $estado_id)->get();
        return response()->json($ciudades);
    }

    /**
     * Retorna datos para DataTable server-side.
     * Incluye columnas calculadas: edad, país, estado, ciudad.
     * Filtros generales por nombre, email, cédula, celular.
     */
    public function getData(Request $request)
    {
        $users = User::with('city.state.country')->select('users.*'); // Cargar relaciones para la ciudad

        return DataTables::of($users)
            ->addColumn('edad', function ($user) {
                return $user->fecha_nacimiento->age; // Usando Carbon
            })
            ->addColumn('ciudad', function ($user) {
                return $user->city->name ?? '';
            })
            ->addColumn('estado', function ($user) {
                return $user->city->state->name ?? '';
            })
            ->addColumn('pais', function ($user) {
                return $user->city->state->country->name ?? '';
            })
            ->addColumn('action', function ($user) {
                return '<a href="'.route('users.edit', $user).'" class="btn btn-sm btn-primary">Editar</a>
                        <form action="'.route('users.destroy', $user).'" method="POST" style="display:inline">
                            '.csrf_field().'
                            '.method_field('DELETE').'
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'¿Seguro?\')">Eliminar</button>
                        </form>';
            })
            ->filterColumn('nombre', function($query, $keyword) {
                $query->where('name', 'like', "%$keyword%");
            })
            ->filterColumn('email', function($query, $keyword) {
                $query->where('email', 'like', "%$keyword%");
            })
            ->filterColumn('cedula', function($query, $keyword) {
                $query->where('cedula', 'like', "%$keyword%");
            })
            ->filterColumn('celular', function($query, $keyword) {
                $query->where('celular', 'like', "%$keyword%");
            })
            // Filtro general (búsqueda en varias columnas)
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && $request->search['value']) {
                    $search = $request->search['value'];
                    $query->where(function($q) use ($search) {
                        $q->where('name', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%")
                        ->orWhere('cedula', 'like', "%$search%")
                        ->orWhere('celular', 'like', "%$search%");
                    });
                }
            }, true) // true para que no aplique el filtro global por defecto
            ->make(true);
    }
}
