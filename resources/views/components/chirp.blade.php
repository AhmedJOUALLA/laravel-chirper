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

            <div class="flex justify-end gap-2">
                @can('update', $chirp)
                <a href="/chirps/{{ $chirp->id }}/edit"
                   class="btn btn-ghost btn-sm">
                    Edit
                </a>
                @endcan

                @can('delete', $chirp)
                <form method="POST" action="/chirps/{{ $chirp->id }}">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-error btn-sm"
                            onclick="return confirm('Are you sure?')">
                        Delete
                    </button>
                </form>
                @endcan

                @auth
                <form method="POST" action="{{ route('chirps.like', $chirp) }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm" >
                        {{ $chirp->is_liked ? 'Unlike' : 'Like' }}
                    </button>
                </form>
                @endauth

                @auth
                <form action="{{ route('chirps.comment', $chirp) }}" method="POST">
                    @csrf
                    <input type="text" placeholder="share your comment" name="content"
                        value="{{ $errors->hasBag('comment' . $chirp->id) ?  old('content') : '' }}" class="@error('content', 'comment' . $chirp->id) input-error @enderror" >
                        @error('content', 'comment' . $chirp->id)
                          <div class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                          </div>
                        @enderror
                    <button type="submit">share</button>
                </form>
                @endauth
                 <span class="text-sm opacity-60" >{{ $chirp->likers_count }} likes</span>
                 <span class="text-sm opacity-60" >{{ $chirp->comments_count }} comments</span>
            </div>
            @forelse($chirp->comments as $comment)
            <div>
                <span>{{ $comment->user?->name ?? 'User' }}</span>
                <p>{{ $comment->content }}</p>
                @can('delete', $comment)
                <form action="{{ route('comments.destroy' , $comment )}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="btn btn-ghost btn-sm"
                        onclick="return confirm('Are you sure?')">Delete</button>
                </form>
                @endcan

                @can('update', $comment)
                <a href="{{ route('comments.edit', $comment) }}"
                   class="btn btn-ghost btn-sm">
                    Edit
                </a>
                @endcan

                
            </div>
            @empty
            <p>No comments yet</p>
            @endforelse
    </div>
</div>
