<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Movie;
use App\Http\Requests\StoreMovieRequest;
use Illuminate\Support\Str;

class MovieController extends Controller

{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $movies = Movie::latest()->paginate(10);

        return Inertia::render('admin/movies/index', [
            'movies' => $movies,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('admin/movies/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMovieRequest $request)
    {
        $data = $request->validated();

        $baseSlug = Str::slug($data['title']) ?: 'movie';
        $slug = $baseSlug;
        $counter = 1;

        while (Movie::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $data['slug'] = $slug;

        // $data['encoded_by'] = $request->user()->employee?->number;
        $data['encoded_by'] = \Illuminate\Support\Facades\DB::table('employees')
            ->value('number');

        abort_if($data['encoded_by'] === null, 403);

        Movie::create($data);

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Movie created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        return Inertia::render('admin/movies/show', [
            'movie' => $movie,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Movie $movie)
    {
        //
        return Inertia::render('admin/movies/edit', [
            'movie' => $movie,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreMovieRequest $request, Movie $movie)
    {
        $movie->update($request->validated());

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Movie updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie)
    {
        if (Movie::whereKey($movie->id)->whereHas('screenings')->exists()) {
            return back()->withErrors([
                'movie' => 'Cannot delete a movie with existing screenings.',
            ]);
        }

        $movie->delete();

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Movie deleted successfully.');
    }
}
