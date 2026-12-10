<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use App\Models\Comment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Chirp $chirp)
    {
        $validated = $request->validateWithBag('comment' . $chirp->id,[
            "content" => "required|string|max:255",
        ]);
        $chirp->comments()->create([
            'content' => $validated['content'] ,
            'user_id' => $request->user()->id
        ]);
        return back();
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
    public function edit(Comment $comment)
    {
        $this->authorize('update', $comment);
        return view('comments.edit', compact('comment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        $this->authorize('update', $comment);
        $validated = $request->validate([
            'content' => 'required|string|max:255',
        ],[
           'content.required' => "Please write something to comment",
          'content.max' => "Comment must be 255 Characters or less" 
        ]);
        $comment->update($validated);

        return redirect(url('/') . '#chirp-' . $comment->chirp_id)->with('success', 'Your comment has been updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);
        $comment->delete() ;
        return back()->with('success', 'your comment has been deleted');
    }
}
