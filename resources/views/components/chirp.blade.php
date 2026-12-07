<div class="card bg-base-100 shadow">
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

        <!--@if(auth()->check() && auth()->id() == $chirp->user_id)-->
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
            </div>
        <!--@endif-->

    </div>
</div>