import { useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { router } from '@inertiajs/react';

export interface Movie {
    id: number;
    title: string;
    description: string;
    actors: string[];
    genres: string[];
    score: string | number;
    rating: string;
    start_date: string;
    end_date: string;
    status: string;
    trailer_url: string;
}

interface Props {
    movie?: Movie;
}

export default function MovieForm({ movie }: Props) {
    const form = useForm({
        title: movie?.title ?? '',
        description: movie?.description ?? '',
        actors: movie?.actors.join(', ') ?? '',
        genres: movie?.genres.join(', ') ?? '',
        score: String(movie?.score ?? ''),
        rating: movie?.rating ?? 'G',
        start_date: movie?.start_date.slice(0, 10) ?? '',
        end_date: movie?.end_date.slice(0, 10) ?? '',
        status: movie?.status ?? 'upcoming',
        trailer_url: movie?.trailer_url ?? '',
    });

    function submit(e: FormEvent<HTMLFormElement>) {
        e.preventDefault();

        form.transform(data => ({
            ...data,
            actors: data.actors.split(',').map(v => v.trim()).filter(Boolean),
            genres: data.genres.split(',').map(v => v.trim()).filter(Boolean),
        }));

        if (movie) {
            form.put(`/admin/movies/${movie.id}`);
        } else {
            form.post('/admin/movies');
        }
    }

    return (
        <form onSubmit={submit} className="mx-auto max-w-4xl space-y-4 text-black bg-gray-200 rounded-lg shadow-md p-5">

            <label>Title</label>
            <input className="w-full border rounded-md p-2" value={form.data.title}
                onChange={e => form.setData('title', e.target.value)} />
            <br />
            <label>Description</label>
            <textarea className="w-full border rounded-md p-2" value={form.data.description}
                onChange={e => form.setData('description', e.target.value)} />
            <br />
            <label>Actors (comma-separated)</label>
            <br />
            <input value={form.data.actors}
                onChange={e => form.setData('actors', e.target.value)} />

            <label>Genres (comma-separated)</label>
            <input value={form.data.genres}
                onChange={e => form.setData('genres', e.target.value)} />

            <label>Score</label>
            <input type="number" min="0" max="10" step="0.01"
                value={form.data.score}
                onChange={e => form.setData('score', e.target.value)} />

            <label>Rating</label>
            <select value={form.data.rating}
                onChange={e => form.setData('rating', e.target.value)}>
                <option value="G">G</option>
                <option value="PG-13">PG-13</option>
                <option value="R-18">R-18</option>
            </select>

            <label>Start Date</label>
            <input type="date" value={form.data.start_date}
                onChange={e => form.setData('start_date', e.target.value)} />

            <label>End Date</label>
            <input type="date" value={form.data.end_date}
                onChange={e => form.setData('end_date', e.target.value)} />

            <label>Status</label>
            <select value={form.data.status}
                onChange={e => form.setData('status', e.target.value)}>
                <option value="upcoming">Upcoming</option>
                <option value="showing">Showing</option>
                <option value="ended">Ended</option>
            </select>

            <label>Trailer URL</label>
            <input type="url" value={form.data.trailer_url}
                onChange={e => form.setData('trailer_url', e.target.value)} />

            {Object.entries(form.errors).map(([field, message]) => (
                <p key={field} className="text-sm text-red-500">
                    {message}
                </p>
            ))}

            <button type="submit" disabled={form.processing} className='text-center w-full bg-gray-800 text-white rounded-lg px-4 py-2'>
                {form.processing
                    ? 'Saving...'
                    : movie ? 'Update Movie' : 'Create Movie'}
            </button>
        </form>
    );
}