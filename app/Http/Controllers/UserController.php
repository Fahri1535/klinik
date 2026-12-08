<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Seluruh route users hanya untuk admin (lihat routes/web.php).

    public function index(Request $request)
    {
        $kata = trim((string) $request->query('q'));

        $users = User::with('roles')
            ->when($kata !== '', fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$kata}%")->orWhere('email', 'like', "%{$kata}%")))
            ->when($request->query('role'), fn ($q, $r) => $q->role($r))
            ->tap(fn ($q) => $this->urutkan($q, $request, [
                'name' => 'name', 'email' => 'email',
                'role' => fn ($q, $d) => $q->orderBy(
                    \Illuminate\Support\Facades\DB::table('roles')->select('roles.name')
                        ->join('model_has_roles', 'roles.id', '=', 'model_has_roles.role_id')
                        ->whereColumn('model_has_roles.model_id', 'users.id')
                        ->where('model_has_roles.model_type', \App\Models\User::class)
                        ->limit(1), $d),
            ], [['name', 'asc']]))
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create', ['user' => new User()]);
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();

        $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
        $user->syncRoles([$data['role']]);

        return redirect()->route('users.index')->with('success', "Akun {$user->name} berhasil ditambahkan.");
    }

    public function edit(User $user)
    {
        return view('users.edit', ['user' => $user->load('roles')]);
    }

    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();

        if ($user->id === $request->user()->id && $data['role'] !== 'admin') {
            return back()->withInput()->with('error', 'Anda tidak bisa mengubah role akun Anda sendiri dari admin.');
        }

        $user->fill(['name' => $data['name'], 'email' => $data['email']]);
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();
        $user->syncRoles([$data['role']]);

        return redirect()->route('users.index')->with('success', "Akun {$user->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return redirect()->route('users.index')->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $nama = $user->name;
        $user->delete();

        return redirect()->route('users.index')->with('success', "Akun {$nama} berhasil dihapus.");
    }
}
