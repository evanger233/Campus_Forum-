<div class="border-l-4 border-gray-300 pl-4 py-2 {{ $comment->parent_id ? 'ml-8 border-blue-200' : '' }}">
    <div class="flex items-start justify-between mb-2">
        <div>
            <span class="font-semibold text-gray-800">{{ $comment->user->name }}</span>
            @if($comment->user->isAdmin())
                <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded ml-1">Admin</span>
            @endif
            <span class="text-gray-500 text-sm ml-2">{{ $comment->created_at->diffForHumans() }}</span>
        </div>
        
        {{-- 只有有权限的用户才能看到编辑/删除按钮 --}}
        @auth
            <div class="flex gap-2">
                @can('update', $comment)
                    <button onclick="toggleEditForm({{ $comment->id }})" 
                            class="text-blue-600 hover:text-blue-800 text-sm">
                        Edit
                    </button>
                @endcan
                
                @can('delete', $comment)
                    <form action="{{ route('comments.destroy', $comment) }}" 
                          method="POST" 
                          onsubmit="return confirm('Delete this comment?');"
                          class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                            Delete
                        </button>
                    </form>
                @endcan
            </div>
        @endauth
    </div>

    {{-- Comment Content --}}
    <div id="comment-content-{{ $comment->id }}">
        <p class="text-gray-700 mb-2">{{ $comment->content }}</p>
    </div>

    {{-- Edit Form (Hidden by default) --}}
    @can('update', $comment)
    <div id="edit-form-{{ $comment->id }}" class="hidden mb-2">
        <form action="{{ route('comments.update', $comment) }}" method="POST">
            @csrf
            @method('PATCH')
            <textarea name="content" 
                      rows="2"
                      class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                      required>{{ $comment->content }}</textarea>
            <div class="mt-2 flex gap-2">
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-700 text-white text-sm font-bold py-1 px-3 rounded">
                    Update
                </button>
                <button type="button" 
                        onclick="toggleEditForm({{ $comment->id }})"
                        class="bg-gray-500 hover:bg-gray-700 text-white text-sm font-bold py-1 px-3 rounded">
                    Cancel
                </button>
            </div>
        </form>
    </div>
    @endcan

    {{-- Reply Button --}}
    @auth
        <button onclick="toggleReplyForm({{ $comment->id }})" 
                class="text-blue-600 hover:text-blue-800 text-sm mb-2">
            Reply
        </button>
    @endauth

    {{-- Reply Form (Hidden by default) --}}
    @auth
    <div id="reply-form-{{ $comment->id }}" class="hidden mb-4">
        <form action="{{ route('comments.store', $post) }}" method="POST">
            @csrf
            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
            <textarea name="content" 
                      rows="2"
                      placeholder="Write a reply..."
                      class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                      required></textarea>
            <div class="mt-2 flex gap-2">
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-700 text-white text-sm font-bold py-1 px-3 rounded">
                    Reply
                </button>
                <button type="button" 
                        onclick="toggleReplyForm({{ $comment->id }})"
                        class="bg-gray-500 hover:bg-gray-700 text-white text-sm font-bold py-1 px-3 rounded">
                    Cancel
                </button>
            </div>
        </form>
    </div>
    @endauth

    {{-- Replies --}}
    @if($comment->replies->count() > 0)
        <div class="mt-4 space-y-4">
            @foreach($comment->replies as $reply)
                @include('posts.partials.comment', ['comment' => $reply, 'post' => $post])
            @endforeach
        </div>
    @endif
</div>

<script>
function toggleReplyForm(commentId) {
    const form = document.getElementById('reply-form-' + commentId);
    form.classList.toggle('hidden');
}

function toggleEditForm(commentId) {
    const content = document.getElementById('comment-content-' + commentId);
    const form = document.getElementById('edit-form-' + commentId);
    content.classList.toggle('hidden');
    form.classList.toggle('hidden');
}
</script>