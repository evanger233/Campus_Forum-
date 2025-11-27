<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $post->title }}
            </h2>
            
            {{-- 只有有权限的用户才能看到编辑/删除按钮 --}}
            @auth
                @if(Auth::user()->can('update', $post) || Auth::user()->can('delete', $post))
                    <div class="flex gap-2">
                        @can('update', $post)
                            <a href="{{ route('posts.edit', $post) }}" 
                               class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                                Edit
                            </a>
                        @endcan
                        
                        @can('delete', $post)
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    Delete
                                </button>
                            </form>
                        @endcan
                    </div>
                @endif
            @endauth
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Success Message --}}
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Post Content --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    
                    {{-- Post Meta --}}
                    <div class="text-sm text-gray-600 mb-4 pb-4 border-b">
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $post->category->name ?? 'Uncategorized' }}</span>
                        <span class="mx-2">•</span>
                        Posted by <strong>{{ $post->user->name }}</strong>
                        @if($post->user->isAdmin())
                            <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded ml-1">Admin</span>
                        @endif
                        <span class="mx-2">•</span>
                        {{ $post->created_at->format('M d, Y') }}
                        <span class="mx-2">•</span>
                        <span>👁 {{ $post->view_count }} views</span>
                        <span class="mx-2">•</span>
                        <span>💬 {{ $post->comments->count() }} comments</span>
                    </div>

                    {{-- Post Content --}}
                    <div class="prose max-w-none mb-6">
                        <p class="text-gray-800 whitespace-pre-wrap">{{ $post->content }}</p>
                    </div>

                    {{-- Post Images --}}
                    @if($post->images->count() > 0)
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
                            @foreach($post->images as $image)
                                <div class="relative">
                                    <img src="{{ asset('storage/' . $image->file_path) }}" 
                                         alt="{{ $image->original_name }}"
                                         class="w-full h-48 object-cover rounded shadow cursor-pointer hover:opacity-90"
                                         onclick="openImageModal('{{ asset('storage/' . $image->file_path) }}')">
                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>
            </div>

            {{-- Comments Section --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="text-lg font-semibold mb-4">Comments ({{ $post->comments->count() }})</h3>

                    {{-- Add Comment Form --}}
                    @auth
                        <form action="{{ route('comments.store', $post) }}" method="POST" class="mb-6">
                            @csrf
                            <div class="mb-4">
                                <textarea name="content" 
                                          rows="3"
                                          placeholder="Write a comment..."
                                          class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('content') border-red-500 @enderror"
                                          required>{{ old('content') }}</textarea>
                                @error('content')
                                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Post Comment
                            </button>
                        </form>
                    @else
                        <div class="bg-gray-100 border border-gray-300 rounded p-4 mb-6 text-center">
                            <p class="text-gray-700">
                                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-semibold">Login</a> 
                                to post a comment
                            </p>
                        </div>
                    @endauth

                    {{-- Comments List --}}
                    <div class="space-y-4">
                        @forelse($post->comments->where('parent_id', null) as $comment)
                            @include('posts.partials.comment', ['comment' => $comment, 'post' => $post])
                        @empty
                            <p class="text-gray-500 text-center py-4">No comments yet. Be the first to comment!</p>
                        @endforelse
                    </div>

                </div>
            </div>

            {{-- Back Link --}}
            <div class="mt-6">
                <a href="{{ route('posts.index') }}" class="text-blue-600 hover:text-blue-800">
                    ← Back to all posts
                </a>
            </div>

        </div>
    </div>

    {{-- Image Modal --}}
    <div id="imageModal" class="hidden fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center" onclick="closeImageModal()">
        <div class="max-w-4xl max-h-screen p-4">
            <img id="modalImage" src="" alt="Full size image" class="max-w-full max-h-full object-contain">
        </div>
    </div>

    <script>
        function openImageModal(src) {
            document.getElementById('modalImage').src = src;
            document.getElementById('imageModal').classList.remove('hidden');
        }
        
        function closeImageModal() {
            document.getElementById('imageModal').classList.add('hidden');
        }
    </script>
</x-app-layout>