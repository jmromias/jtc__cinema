import { Head, Link, router } from '@inertiajs/react';

interface Movie {
    id: number;
    title: string;
    rating: string;
    status: string;
}

interface Props {
    movies: {
        data: Movie[];
        current_page: number;
        last_page: number;
        total: number;
    };
    errors: {
        movie?: string;
    };
}

export default function Index({ movies, errors }: Props) {
    function deleteMovie(movie: Movie) {
        if (confirm(`Delete ${movie.title}?`)) {
            router.delete(`/admin/movies/${movie.id}`);
        }
    }

    return (
        <>
            <Head title="Movie Management" />

            <div className="space-y-4 p-6">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">Movie Management</h1>

                    <Link href="/admin/movies/create">
                        + Create Movie
                    </Link>
                </div>

                <p>Total movies: {movies.total}</p>

                {errors?.movie && (
                    <p className="text-red-500">{errors.movie}</p>
                )}

                <table className="w-full text-left">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        {movies.data.map(movie => (
                            <tr key={movie.id} className="border-b">
                                <td>{movie.id}</td>
                                <td>{movie.title}</td>
                                <td>{movie.rating}</td>
                                <td>{movie.status}</td>
                                <td className="space-x-3 py-2">
                                    <Link href={`/admin/movies/${movie.id}`}>
                                        View
                                    </Link>

                                    <Link href={`/admin/movies/${movie.id}/edit`}>
                                        Edit
                                    </Link>

                                    <button
                                        onClick={() => deleteMovie(movie)}
                                        className="text-red-500"
                                    >
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>

                <div className="flex items-center gap-4">
                    {movies.current_page > 1 && (
                        <Link href={`?page=${movies.current_page - 1}`}>
                            Previous
                        </Link>
                    )}

                    <span>
                        Page {movies.current_page} of {movies.last_page}
                    </span>

                    {movies.current_page < movies.last_page && (
                        <Link href={`?page=${movies.current_page + 1}`}>
                            Next
                        </Link>
                    )}
                </div>
            </div>
        </>
    );
}