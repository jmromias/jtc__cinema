import { Head } from '@inertiajs/react';
import MovieForm from './components/MovieForm';
import type { Movie } from './components/MovieForm';

export default function Edit({ movie }: { movie: Movie }) {
    return (
        <div className="p-6">
            <Head title="Edit Movie" />

            <h1 className="mb-4 text-2xl font-bold">Edit Movie</h1>

            <MovieForm movie={movie} />
        </div>
    );
}