<x-layout>
  <div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mt-8">Edit comment</h1>

    <div class="card bg-base-100 shadow mt-8">
      <div class="card-body">
          <form action="{{ route('comments.update', $comment) }}" method="POST">
              @csrf
              @method('PUT')
              <input type="text" placeholder="share your comment" name="content"
                  value="{{ old('content', $comment->content ) }}" class="input input-bordered w-full @error('content') input-error @enderror" >
                  @error('content')
                    <div class="label">
                      <span class="label-text-alt text-error">{{ $message }}</span>
                    </div>
                  @enderror

              <div class="card-actions justify-between mt-4">
                <a href="{{url('/')}}#chirp-{{ $comment->chirp_id }}" class="btn btn-ghost btn-sm">
                  Cancel
                </a>
                
                <button type="submit" class="btn btn-primary btn-sm">
                  Update Comment
                </button>
              </div>
          </form>
      </div>
    </div>
  </div> 
</x-layout>
