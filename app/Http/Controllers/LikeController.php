<?php

namespace App\Http\Controllers;

use App\Models\Chirp;


class LikeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Chirp $chirp)
    {
        auth()->user()->likedChirps()->toggle($chirp->id) ;
        return back();
    }
}
