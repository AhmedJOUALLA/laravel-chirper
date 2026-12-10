<div class="card bg-base-100 shadow" id="chirp-{{$chirp->id}}">
    <div class="card-body">

        <div class="flex justify-between">
            <span class="font-bold">
                {{ $chirp->user?->name ?? 'Unknown user' }}
            </span>

            <span class="text-sm opacity-60">
                {{ $chirp->created_at->diffForHumans() }}
            </span>
        </div>

        <p class="mt-2">
            {{ $chirp->message }}
        </p>

        <div class="flex items-center gap-3 text-sm opacity-60">
            <span class="text-sm opacity-60" >{{ $chirp->likers_count }} likes</span>
            <span class="text-sm opacity-60" >{{ $chirp->comments_count }} comments</span>
        </div>

            <div class="flex justify-end gap-2">
                @can('update', $chirp)
                <a href="/chirps/{{ $chirp->id }}/edit"
                   class="btn btn-ghost btn-sm">
                    Edit
                </a>
                @endcan

                @auth
                <form method="POST" action="{{ route('chirps.like', $chirp) }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm" >
                        {{ $chirp->is_liked ? 'Unlike' : 'Like' }}
                    </button>
                </form>
                @endauth

                @can('delete', $chirp)
                <form method="POST" action="/chirps/{{ $chirp->id }}">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-error btn-outline btn-sm"
                            onclick="return confirm('Are you sure?')">
                        Delete
                    </button>
                </form>
                @endcan

                @auth
                <form action="{{ route('chirps.comment', $chirp) }}" method="POST">
                    @csrf
                    <div class="join w-full">
                        <input type="text" placeholder="share your comment" name="content"
                            value="{{ $errors->hasBag('comment' . $chirp->id) ?  old('content') : '' }}"
                            class="@error('content', 'comment' . $chirp->id) input-error @enderror" >
                        <button type="submit" class="btn btn-primary btn-sm join-item">share</button>
                    </div>
                    @error('content', 'comment' . $chirp->id)
                      <div class="label">
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                      </div>
                    @enderror
                </form>
                @endauth
            </div>

            <div class="mt-4 pt-4 border-t border-base-300 space-y-3">
                @forelse($chirp->comments as $comment)
                    <div class="bg-base-200 rounded-lg p-3 flex justify-between items-start gap-2">

                        <div>
                            <span class="font-semibold text-sm">{{ $comment->user?->name ?? 'User' }}</span>
                            <p class="text-sm mt-1">{{ $comment->content }}</p>
                        </div>

                        <div class="flex items-center gap-1 shrink-0">
                            @can('update', $comment)
                                <a href="{{ route('comments.edit', $comment) }}" class="btn btn-ghost btn-xs">Edit</a>
                            @endcan

                            @can('delete', $comment)
                                <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-xs text-error"
                                            onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            @endcan

                            @auth
                            <form method="POST" action="{{ route('comments.like', $comment) }}">
                                @csrf
                                <button type="submit" class="btn btn-ghost btn-sm" >
                                    {{ $comment->is_liked ? 'Unlike' : 'Like' }}
                                </button>
                            </form>
                            @endauth

                            <span class="text-xs opacity-60" >{{ $comment->likers_count }}</span>
                            
                        </div>
                    </div>
                @empty
                    <p class="text-sm opacity-60">No comments yet</p>
                @endforelse
            </div>
    </div>
</div>
