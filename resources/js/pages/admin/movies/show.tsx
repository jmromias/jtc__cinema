import { Head, Link } from '@inertiajs/react';

interface Movie {
    id: number;
    title: string;
    slug: string;
    description: string;
    actors: string[];
    genres: string[];
    score: string;
    rating: string;
    status: string;
    start_date: string;
    end_date: string;
    trailer_url: string;
}

export default function Show({ movie }: { movie: Movie }) {
    return (
        <>
            <Head title={movie.title} />

            <div className="space-y-4 p-6">
                <Link href="/admin/movies">Back to Movies</Link>

                <h1 className="text-2xl font-bold">{movie.title}</h1>

                <p>{movie.description}</p>

                <p>Actors: {movie.actors.join(', ')}</p>
                <p>Genres: {movie.genres.join(', ')}</p>
                <p>Score: {movie.score}/10</p>
                <p>Rating: {movie.rating}</p>
                <p>Status: {movie.status}</p>
                <p>Start Date: {movie.start_date.slice(0, 10)}</p>
                <p>End Date: {movie.end_date.slice(0, 10)}</p>

                <a href={movie.trailer_url} target="_blank"
                    rel="noopener noreferrer">
                    Watch Trailer
                </a>

                <Link href={`/admin/movies/${movie.id}/edit`}>
                    Edit Movie
                </Link>
            </div>
        </>
    );
}