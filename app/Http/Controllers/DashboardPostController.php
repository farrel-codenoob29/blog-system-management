<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class DashboardPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            if (auth()->user()->hasRole('admin')) {
                $posts = Post::with('category')->latest(); // Eager load category
            } else {
                $posts = Post::with('category')
                    ->where('author_id', auth()->id())
                    ->latest();
            }

            return DataTables::of($posts)
                ->addIndexColumn()
                ->addColumn('category', function ($row) {
                    return $row->category ? $row->category->name : '-'; // Ambil nama kategori
                })
                ->addColumn('action', function ($row) {
                    $showUrl = route('posts.show', $row->slug);
                    $editUrl = route('posts.edit', $row->slug);
                    $deleteUrl = route('posts.destroy', $row->slug);

                    return '
        <div class="flex space-x-2">
            <a href="' . $showUrl . '" class="inline-block px-3 py-1 bg-green-500 text-white text-sm rounded hover:bg-blue-600">Show</a>
            <a href="' . $editUrl . '" class="inline-block px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-green-600">Edit</a>
            <form action="' . $deleteUrl . '" method="POST" onsubmit="return confirm(\'Yakin ingin menghapus?\')" class="inline">
                ' . csrf_field() . method_field('DELETE') . '
                <button type="submit" class="px-3 py-1 bg-red-500 text-white text-sm rounded hover:bg-red-600">Delete</button>
            </form>
        </div>
    ';
                })
                ->rawColumns(['action']) // penting untuk render HTML button
                ->make(true);
        }

        return view('dashboard.posts.index');
    }


    public function data(Request $request)
    {
        // Cek apakah user adalah admin
        if (auth()->user()->hasRole('admin')) {
            // Admin melihat semua post
            $posts = Post::with('category', 'author')->latest();
        } else {
            // Non-admin hanya melihat post miliknya
            $posts = Post::with('category', 'author')
                ->where('author_id', auth()->id())
                ->latest()->get();
        }

        return DataTables::of($posts)
            ->addIndexColumn()

            // Kolom kategori
            ->addColumn('category', function ($post) {
                return $post->category ? $post->category->name : '-';
            })

            // Kolom author
            ->addColumn('author', function ($row) {
                return $row->author ? $row->author->name : '-';
            })

            // Kolom aksi (Edit dan Delete)
            ->addColumn('action', function ($row) {
                $editUrl = route('dashboard.posts.edit', $row->id);
                $deleteUrl = route('dashboard.posts.destroy', $row->id);

                return '
                <a href="' . $editUrl . '" class="btn btn-sm btn-primary">Edit</a>
                <form action="' . $deleteUrl . '" method="POST" style="display:inline-block; margin-left: 5px;">
                    ' . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin ingin menghapus?\')">Delete</button>
                </form>
            ';
            })

            // Render kolom action sebagai HTML
            ->rawColumns(['action'])

            ->make(true);
    }





    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.posts.create', [
            'categories' => Category::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Post $post)
    {
        if ($post->author_id !== auth()->id() && auth()->user()->hasRole('user')) {
            abort(403);
        }

        $validatedData = $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:posts',
            'category_id' => 'required',
            'image' => 'image|file|max:1024',
            'body' => 'required'
        ]);

        if ($request->file('image')) {
            $validatedData['image'] = $request->file('image')->store('post-images');
        }

        $validatedData['author_id'] = auth()->user()->id;
        Post::create($validatedData);

        return redirect('/dashboard/posts')->with('success', 'Artikel baru telah di tambah!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        if (!Auth::check() || (Auth::id() !== $post->author_id && !Auth::user()?->hasRole('admin'))) {
            abort(403, 'Post ini bukan milik anda!');
        }
        return view('dashboard.posts.show', [
            'post' => $post
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post) // <-- untuk nampilin view edit
    {
        if (auth()->user()->hasRole('user') && auth()->id() !== $post->author_id) {
            abort(403, 'Anda tidak punya izin untuk melihat post ini.');
        }

        return view('dashboard.posts.edit', [
            'post' => $post,
            'categories' => Category::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)// <-- untuk memproses edit datanya
    {
        if (!Auth::check() || (Auth::id() !== $post->author_id && !Auth::user()?->hasRole('admin'))) {
            abort(403, 'Post ini bukan milik anda!');
        }

        $rules = ([
            'title' => 'required|max:255',
            'category_id' => 'required',
            'image' => 'image|file|max:1024',
            'body' => 'required'
        ]);

        if ($request->slug != $post->slug) {
            $rules['slug'] = 'required|unique:posts'; //jika slug yang dimasukkan berbeda dengan slug yg ada di database, maka slug yg baru tersebut harus berbeda dengan slug lain yg ada di database
        }

        $validatedData = $request->validate($rules);

        if ($request->file('image')) {
            if ($request->oldImage) {
                Storage::delete($request->oldImage);
            }
            $validatedData['image'] = $request->file('image')->store('post-images'); //jika user mengupload gambar, maka hapus gambar lamanya kemudian di overrite atau di timpa dengan gambar yang barusan ditambah di dalam folder post-images nya.
        }

        $validatedData['author_id'] = auth()->user()->id;
        Post::where('id', $post->id)->update($validatedData);

        return redirect('/dashboard/posts')->with('success', 'Artikel telah di edit!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        if (!Auth::check() || (Auth::id() !== $post->author_id && !Auth::user()?->hasRole('admin'))) {
            abort(403, 'Post ini bukan milik anda!');
        }

        if ($post->image) {
            Storage::delete($post->image);
        }
        Post::destroy($post->id);
        return redirect('/dashboard/posts')->with('success', 'Artikel telah dihapus!');
    }

    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(Post::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }
}
