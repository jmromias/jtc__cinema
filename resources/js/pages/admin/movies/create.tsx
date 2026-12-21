import { Head } from '@inertiajs/react';
import MovieForm from './components/MovieForm';

export default function Create() {
    return (
        <div className="p-6 w-1/2 mx-auto bg-white rounded-xl shadow-md my-4">
            <Head title="Create Movie" />

            <h1 className="mx-auto mb-4 text-2xl font-bold">Create Movie</h1>

            <MovieForm />
        </div>
    );
}