<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::orderBy('updated_at', 'desc')->get();
        return view('backend.v_user.index', [
            'judul' => 'Data User',
            'index' => $user
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.v_user.create', [
            'judul' => 'Tambah User',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $messages = [
            'foto.image' => 'Format gambar gunakan file dengan ekstensi jpeg, jpg, png, atau gif.',
            'foto.max' => 'Ukuran file gambar Maksimal adalah 1024 KB.'
        ];

        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|max:255|email|unique:user',
            'role' => 'required|in:0,1',
            'hp' => 'required|digits_between:10,13',
            'password' => 'required|min:4|confirmed',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:1024',
        ], $messages);

        $validatedData['status'] = 0;

        $password = $request->input('password');
        $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/';

        if (!preg_match($pattern, $password)) {
            return redirect()->back()->withErrors([
                'password' => 'Password harus terdiri dari kombinasi huruf besar, huruf kecil, angka, dan simbol karakter.'
            ])->withInput();
        }

        if ($request->hasFile('foto')) {
            $validatedData['foto'] = $this->storePhoto($request->file('foto'));
        }

        $validatedData['password'] = Hash::make($validatedData['password']);
        User::create($validatedData);

        return redirect()->route('backend.user.index')->with('success', 'Data berhasil tersimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);

        return view('backend.v_user.edit', [
            'judul' => 'Ubah User',
            'edit' => $user
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // ddd($request);
        $user = User::findOrFail($id);

        $rules = [
            'name' => 'required|max:255',
            'email' => ['required', 'max:255', 'email', Rule::unique('user', 'email')->ignore($user->id)],
            'hp' => 'nullable|digits_between:10,13',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:1024',
        ];

        $messages = [
            'foto.image' => 'Format gambar gunakan file dengan ekstensi jpeg, jpg, png, atau gif.',
            'foto.max' => 'Ukuran file gambar Maksimal adalah 1024 KB.'
        ];

        $isEditingOwnProfile = $request->user()->is($user);
        if (!$isEditingOwnProfile) {
            $rules['role'] = 'required|in:0,1';
            $rules['status'] = 'required|in:0,1';
        }

        $validatedData = $request->validate($rules, $messages);

        if ($request->hasFile('foto')) {
            $oldPhoto = $user->foto;
            $validatedData['foto'] = $this->storePhoto($request->file('foto'));
        } else {
            $oldPhoto = null;
        }

        $user->update($validatedData);

        if ($oldPhoto && $oldPhoto !== $user->foto) {
            Storage::disk('public')->delete('img-user/' . $oldPhoto);
        }

        return redirect()->route('backend.user.index')->with('success', 'Data berhasil diperbaharui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        if (request()->user()->is($user)) {
            return redirect()->route('backend.user.index')
                ->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        $photo = $user->foto;
        $user->delete();

        if ($photo) {
            Storage::disk('public')->delete('img-user/' . $photo);
        }

        return redirect()->route('backend.user.index')->with('success', 'Data berhasil dihapus');
    }

    private function storePhoto(\Illuminate\Http\UploadedFile $photo): string
    {
        $fileName = Str::uuid() . '.' . $photo->extension();
        $storedPath = $photo->storeAs('img-user', $fileName, [
            'disk' => 'public',
            'throw' => true,
        ]);

        if ($storedPath === false) {
            throw new \RuntimeException('Foto user gagal disimpan.');
        }

        return $fileName;
    }
}