<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class ChirpController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $chirps = Chirp::with([
            'user',
            'comments' => function($query){
                $query->with('user')
                ->withCount('likers')
                ->withExists([
                    'likers as is_liked' => function($query) {
                        $query->where('users.id', auth()->id());
                    }
                ]);
            }
        ])
        ->withCount(['likers', 'comments'])
        ->withExists([
            'likers as is_liked' => function($query) {
                $query->where('users.id', auth()->id());
            }
        ])
        ->latest()
        ->paginate(50);
        return view('home', ['chirps' => $chirps]);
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
    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ], [
            'message.required' => 'Please write Something to chirp!',
            'message.max' => 'Chirps must be 255 characters or less',
        ]);
        auth()->user()->chirps()->create($validated);
        return redirect('/')->with('success', 'Your Chrip has been posted!');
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
    public function edit(Chirp $chirp)
    {
        $this->authorize('update', $chirp);
        return view('chirps.edit', compact('chirp'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chirp $chirp)
    {
        $this->authorize('update', $chirp);

        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ], [
            'message.required' => 'Please write Something to chirp!',
            'message.max' => 'Chirps must be 255 characters or less',
        ]);

        $chirp->update($validated);

        return redirect('/')->with('success', 'Your Chrip has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chirp $chirp)
    {
        $this->authorize('delete', $chirp);
        $chirp->delete();

        return redirect('/')->with('success', 'Your Chrip has been deleted!');
    }
}
