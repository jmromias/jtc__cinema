import { Head } from '@inertiajs/react';
import MovieForm from './components/MovieForm';

export default function Create() {
    return (
        <div className="p-6">
            <Head title="Create Movie" />

            <h1 className="mb-4 text-2xl font-bold">Create Movie</h1>

            <MovieForm />
        </div>
    );
}