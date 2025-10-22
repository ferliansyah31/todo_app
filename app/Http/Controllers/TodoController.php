<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    public function login()
{
    return view('dashboard.login');
}

public function register()
{
    return view('dashboard.register');
}

    /**
     * Display a listing of the resource.
     */
    public function index()
{
    // ambil data pada table todos melalui model Todo
    // data yang diambil merupakan data yang telah difilter berdasarkan user_id (data yang diambil merupakan data todo yang dibuat oleh id yang sama dengan id user yang loginnya)
    $todos = Todo::where('user_id', '=', Auth::user()->id)->get();
    // kirim data yang telah diambil dan disimpan ke variable bernama todos
    // data dikirim ke file view index pada folder dashboard
    return view('dashboard.index', compact('todos'));
}

    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //menapilkan halaman input form tambah data
        return view('dashboard.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi form
    $request->validate([
    'title' => 'required|min:3',
    'date' => 'required',
    'description' => 'required|min:8',
    ]);

    // kirim data ke database yg table todos : model Todo
        // yg ' ' = nama column
    // yg $request-> = value nama di input
    // kenapa kirim 5 data pdhl di input ada 3 inputan? kalau dicek di table todos itu kan ada 6 column yg harus diisi, salah satunya column done_date yg nullable, kalau nullable itu gausa diisi gpp jd ga diisi dulu
    // user_id ngambil id dari fitur auth (history login), supaya tau itu todo punya siapa
    // column status kan boolean, jd klo status si todo blm dikerjain = 0
    Todo::create([
        'title' => $request->title,
        'date' => $request->date,
        'description' => $request->description,
        'user_id' => Auth::user()->id,
        'status' => 0,
    ]);

    // kalau berhasil tambah ke db, bakal diarahkan ke halaman dashboard dengan menampilkan pemberitahuan
    return redirect()->route('todo.index')->with('addTodo', 'Berhasil menambahkan data Todo!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // parameter $id mengambil data path dinamis {id}
        // ambil satu baris data yang memiliki value column id sama dengan data path dinamis id yang dikirim ke route
        $todo = Todo::where('id', $id)->first();
        // kemudian arahkan/tampilkan file view yang bernama edit.blade.php dan kirim data dari $todo ke file edit tersebut dengan bantuan compact
        return view('dashboard.edit', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     */
        public function update(Request $request, $id)
        {
            // validasi input
            $request->validate([
                'title' => 'required|min:3',
                'date' => 'required',
                'description' => 'required|min:8',
            ]);

            // update berdasarkan id dari route
            Todo::where('id', $id)->update([
                'title' => $request->title,
                'date' => $request->date,
                'description' => $request->description,
                'user_id' => Auth::user()->id,
                'status' => 0,
            ]);

            return redirect()->route('todo.index')->with('successUpdate', 'Berhasil mengubah data!');
        }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //cari data yang mau dihapus, kalo ketemu langsung hapus datanya
        Todo::where('id', $id)->delete();
        //kalau berhasil arahin balik ke halaman data dengan pemberitahuan 
        return redirect()->route('todo.index')->with('successDelete', 'Berhasil menghapus data ToDo!');
    }

    public function registerAccount(Request $request)
    {
    // validasi input
    $request->validate([
        'email' => 'required|email:dns',
        'username' => 'required|min:4|max:8',
        'password' => 'required|min:4',
        'name' => 'required|min:3',
    ]);

    // input data ke db
    User::create([
        'name' => $request->name,
        'username' => $request->username,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // redirect kemana setelah berhasil tambah data + dikirim pemberitahuan
    return redirect('/')->with('success', 'Berhasil menambahkan akun! silahkan login');
    }

    public function auth(Request $request)
{
    $request->validate([
        'username' => 'required|exists:users,username',
        'password' => 'required',
    ],[
        'username.exists' => "This username doesn't exists"
    ]);

    $user = $request->only('username', 'password');
    if (Auth::attempt($user)) {
        return redirect()->route('todo.index');
    } else {
        // dd('salah');
        return redirect('/')->with('fail', "Gagal login, periksa dan coba lagi!");
    }
    }

    public function logout()
    {
    Auth::logout();
    return redirect('/');
    }

public function updateToComplated($id)
{
    $todo = Todo::findOrFail($id);
    $todo->update([
        'status' => 1,
        'done_date' => \Carbon\Carbon::now(),
    ]);

    return redirect()->route('todo.index')->with('done', 'Todo berhasil diselesaikan!');
}


}
