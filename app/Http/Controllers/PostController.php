<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\PostImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function __construct()
    {
        // 只有登录用户才能创建、编辑、删除帖子
        $this->middleware('auth')->except(['index', 'show']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Post::with(['user', 'category', 'comments', 'images'])
            ->where('is_published', true);
    
        // 搜索功能
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }
    
        // 分类筛选
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }
    
        $posts = $query->latest()->paginate(10);
        $categories = \App\Models\Category::all();
    
        return view('posts.index', compact('posts', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
            'category_id' => 'required|exists:categories,id',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // 创建帖子
        $post = Auth::user()->posts()->create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'category_id' => $validated['category_id'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(6),
        ]);

        // 处理图片上传
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('uploads/posts', 'public');
                
                PostImage::create([
                    'post_id' => $post->id,
                    'original_name' => $image->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $image->getMimeType(),
                    'file_size' => $image->getSize(),
                ]);
            }
        }

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        // 增加浏览次数
        $post->incrementViewCount();
        
        // 加载关系
        $post->load(['user', 'category', 'images', 'comments.user', 'comments.replies.user']);

        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        // 使用Policy检查权限
        $this->authorize('update', $post);

        $categories = Category::all();
        return view('posts.edit', compact('post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        // 使用Policy检查权限
        $this->authorize('update', $post);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
            'category_id' => 'required|exists:categories,id',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'exists:post_images,id',
        ]);

        // 更新帖子
        $post->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'category_id' => $validated['category_id'],
        ]);

        // 删除选中的图片
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $image = PostImage::find($imageId);
                if ($image && $image->post_id === $post->id) {
                    Storage::disk('public')->delete($image->file_path);
                    $image->delete();
                }
            }
        }

        // 上传新图片
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('uploads/posts', 'public');
                
                PostImage::create([
                    'post_id' => $post->id,
                    'original_name' => $image->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $image->getMimeType(),
                    'file_size' => $image->getSize(),
                ]);
            }
        }

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        // 使用Policy检查权限
        $this->authorize('delete', $post);

        // 删除所有关联的图片
        foreach ($post->images as $image) {
            Storage::disk('public')->delete($image->file_path);
        }

        // 删除帖子
        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted successfully!');
    }
}