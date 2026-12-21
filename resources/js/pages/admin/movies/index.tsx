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

            <div className="space-y-4 p-6 mx-auto">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl mx-auto font-bold">Movie Management</h1>

                    <Link href="/admin/movies/create">
                        + Create Moviesss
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


// import { useState } from "react";
// import { Button } from "@/components/ui/button";
// import { Badge } from "@/components/ui/badge";
// import { Card } from "@/components/ui/card";
// import {
//   Dialog,
//   DialogContent,
//   DialogDescription,
//   DialogFooter,
//   DialogHeader,
//   DialogTitle,
//   DialogTrigger,
// } from "@/components/ui/dialog";
// import { Ticket, Clock, Star, Sparkles, Calendar, Film } from "lucide-react";

// const MOVIES = [
//   {
//     id: 1,
//     title: "Interstellar",
//     subtitle: "10th Anniversary IMAX Re-Release",
//     genre: "Sci-Fi • Adventure",
//     duration: "2h 49m",
//     rating: "PG-13",
//     score: "8.7",
//     format: "IMAX 2D",
//     cinema: "Cinema 1 • Dolby Atmos",
//     poster: "https://unsplash.com",
//     times: ["1:00 PM", "4:15 PM", "7:30 PM", "10:30 PM"],
//     price: "₱550",
//   },
//   {
//     id: 2,
//     title: "Dune: Part Two",
//     subtitle: "Director's Cut Screening",
//     genre: "Sci-Fi • Action",
//     duration: "2h 46m",
//     rating: "PG-13",
//     score: "8.8",
//     format: "4DX",
//     cinema: "Cinema 2 • Motion Seats",
//     poster: "https://unsplash.com",
//     times: ["2:00 PM", "5:30 PM", "9:00 PM"],
//     price: "₱680",
//   },
//   {
//     id: 3,
//     title: "The Batman",
//     subtitle: "Midnight Noir Special",
//     genre: "Action • Crime",
//     duration: "2h 56m",
//     rating: "R-13",
//     score: "7.9",
//     format: "Director's Club",
//     cinema: "VIP Lounge 1",
//     poster: "https://unsplash.com",
//     times: ["6:00 PM", "9:45 PM"],
//     price: "₱750",
//   },
// ];

// export default function MovieShowcase() {
//   const [selectedTime, setSelectedTime] = useState("7:30 PM");

//   return (
//     <div className="min-h-screen bg-zinc-950 text-zinc-100 selection:bg-amber-500 selection:text-zinc-950">
//       {/* Top Cinema Navbar */}
//       <header className="border-b border-zinc-800/80 bg-zinc-950/80 backdrop-blur-md sticky top-0 z-10">
//         <div className="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
//           <div className="flex items-center gap-2.5">
//             <div className="bg-amber-500 p-1.5 rounded-lg text-zinc-950">
//               <Film className="h-5 w-5" />
//             </div>
//             <span className="text-xl font-extrabold tracking-tight">
//               JTC <span className="text-amber-400">CINEMA</span>
//             </span>
//           </div>
//           <div className="flex items-center gap-3 text-sm text-zinc-400">
//             <Calendar className="h-4 w-4 text-amber-400" />
//             <span>Today, Dec 16</span>
//           </div>
//         </div>
//       </header>

//       {/* Main Content */}
//       <main className="max-w-7xl mx-auto px-6 py-10">
//         <div className="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
//           <div>
//             <div className="inline-flex items-center gap-1.5 text-amber-400 text-xs font-semibold uppercase tracking-widest mb-2">
//               <Sparkles className="h-3.5 w-3.5" /> Now Showing
//             </div>
//             <h1 className="text-4xl font-extrabold tracking-tight text-white">
//               Experience Movies in Pure Luxury
//             </h1>
//           </div>
//           <p className="text-zinc-400 text-sm max-w-md">
//             Select a film below to reserve recliner seats and pre-order snacks.
//           </p>
//         </div>

//         {/* Movie Poster Grid */}
//         <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
//           {MOVIES.map((movie) => (
//             <Card
//               key={movie.id}
//               className="group overflow-hidden bg-zinc-900/60 border-zinc-800/80 hover:border-amber-500/50 transition-all duration-300 flex flex-col justify-between shadow-2xl"
//             >
//               <div>
//                 {/* Poster Image with Gradient Overlay */}
//                 <div className="relative h-80 overflow-hidden">
//                   <img
//                     src={movie.poster}
//                     alt={movie.title}
//                     className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
//                   />
//                   <div className="absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/40 to-transparent" />

//                   {/* Floating Top Badges */}
//                   <div className="absolute top-3 left-3 right-3 flex justify-between items-center">
//                     <Badge className="bg-amber-500 text-zinc-950 font-bold hover:bg-amber-400">
//                       {movie.format}
//                     </Badge>
//                     <div className="flex items-center gap-1 bg-zinc-950/80 backdrop-blur-md px-2.5 py-1 rounded-full text-xs font-semibold text-amber-400 border border-zinc-800">
//                       <Star className="h-3.5 w-3.5 fill-amber-400" />
//                       {movie.score}
//                     </div>
//                   </div>

//                   {/* Title Over Bottom of Poster */}
//                   <div className="absolute bottom-3 left-4 right-4">
//                     <p className="text-xs font-medium text-amber-400 mb-0.5">
//                       {movie.subtitle}
//                     </p>
//                     <h2 className="text-2xl font-bold text-white leading-tight">
//                       {movie.title}
//                     </h2>
//                   </div>
//                 </div>

//                 {/* Metadata & Showtime Pills */}
//                 <div className="p-5 space-y-4">
//                   <div className="flex items-center justify-between text-xs text-zinc-400">
//                     <span>{movie.genre}</span>
//                     <span className="flex items-center gap-1">
//                       <Clock className="h-3.5 w-3.5 text-zinc-500" />
//                       {movie.duration} •{" "}
//                       <span className="border border-zinc-700 px-1.5 py-0.5 rounded text-[10px] text-zinc-300">
//                         {movie.rating}
//                       </span>
//                     </span>
//                   </div>

//                   <div>
//                     <p className="text-xs text-zinc-500 mb-2">{movie.cinema}</p>
//                     <div className="flex flex-wrap gap-1.5">
//                       {movie.times.map((t) => (
//                         <span
//                           key={t}
//                           className="text-xs px-2.5 py-1 rounded-md bg-zinc-800/90 text-zinc-300 border border-zinc-700/60"
//                         >
//                           {t}
//                         </span>
//                       ))}
//                     </div>
//                   </div>
//                 </div>
//               </div>

//               {/* Card Footer */}
//               <div className="px-5 pb-5 pt-2 flex items-center justify-between border-t border-zinc-800/60">
//                 <div>
//                   <span className="text-[11px] text-zinc-500 block">Starting at</span>
//                   <span className="text-lg font-bold text-white">{movie.price}</span>
//                 </div>

//                 <Dialog>
//                   <DialogTrigger
//                     render={
//                       <Button className="bg-amber-500 text-zinc-950 hover:bg-amber-400 font-semibold shadow-lg shadow-amber-500/20" />
//                     }
//                     onClick={() => setSelectedTime(movie.times[0])}
//                   >
//                     <Ticket className="mr-2 h-4 w-4" />
//                     Book Now
//                   </DialogTrigger>

//                   <DialogContent className="bg-zinc-900 border-zinc-800 text-zinc-100 sm:max-w-md">
//                     <DialogHeader>
//                       <DialogTitle className="text-xl text-white">
//                         {movie.title}
//                       </DialogTitle>
//                       <DialogDescription className="text-zinc-400">
//                         {movie.cinema} • {movie.format} ({movie.price}/seat)
//                       </DialogDescription>
//                     </DialogHeader>

//                     <div className="py-4">
//                       <label className="text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-3 block">
//                         Select Screening Time
//                       </label>
//                       <div className="grid grid-cols-2 gap-2.5">
//                         {movie.times.map((time) => (
//                           <Button
//                             key={time}
//                             variant="outline"
//                             className={
//                               selectedTime === time
//                                 ? "bg-amber-500 text-zinc-950 border-amber-500 hover:bg-amber-400 hover:text-zinc-950 font-bold"
//                                 : "bg-zinc-950 border-zinc-800 text-zinc-300 hover:bg-zinc-800 hover:text-white"
//                             }
//                             onClick={() => setSelectedTime(time)}
//                           >
//                             {time}
//                           </Button>
//                         ))}
//                       </div>
//                     </div>

//                     <DialogFooter>
//                       <Button
//                         className="w-full bg-amber-500 text-zinc-950 hover:bg-amber-400 font-bold"
//                         onClick={() =>
//                           alert(`Selected ${movie.title} at ${selectedTime}`)
//                         }
//                       >
//                         Choose Seats →
//                       </Button>
//                     </DialogFooter>
//                   </DialogContent>
//                 </Dialog>
//               </div>
//             </Card>
//           ))}
//         </div>
//       </main>
//     </div>
//   );
// }
