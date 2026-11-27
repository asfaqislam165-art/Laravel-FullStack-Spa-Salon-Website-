@extends('layouts.admin')

@section('admin-content')
<div class="space-y-6 sm:space-y-8 max-w-7xl mx-auto py-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl sm:text-3xl font-serif text-brand-pink">Client Reviews Management</h1>
        <a href="{{ route('admin.reviews.create') }}" class="px-4 py-2 bg-brand-pink text-black font-semibold rounded-xl text-xs sm:text-sm hover:opacity-90 transition shadow">
            + Add Review
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-950/80 border border-emerald-500/50 text-emerald-300 p-4 rounded-xl text-sm shadow-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm text-neutral-300">
                <thead class="bg-neutral-800 text-neutral-400 uppercase text-xs border-b border-neutral-700">
                    <tr>
                        <th class="p-4">Client</th>
                        <th class="p-4">Rating</th>
                        <th class="p-4">Comment</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-800">
                    @forelse($reviews as $rev)
                        <tr class="hover:bg-neutral-800/40 transition">
                            <td class="p-4 flex items-center gap-3 whitespace-nowrap">
                                @if($rev->image)
                                    <img src="{{ asset('storage/' . $rev->image) }}" class="w-10 h-10 rounded-full object-cover border border-neutral-700">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-neutral-800 flex items-center justify-center text-brand-pink font-bold">
                                        {{ substr($rev->name, 0, 1) }}
                                    </div>
                                @endif
                                <span class="font-medium text-white">{{ $rev->name }}</span>
                            </td>
                            <td class="p-4 text-amber-400 font-semibold whitespace-nowrap">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $rev->rating) ★ @else <span class="text-neutral-700">★</span> @endif
                                @endfor
                            </td>
                            <td class="p-4 text-neutral-300 max-w-xs truncate">{{ $rev->comment }}</td>
                            <td class="p-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.reviews.edit', $rev->id) }}" class="px-3 py-1.5 bg-sky-600 hover:bg-sky-500 text-white rounded-lg text-xs font-medium transition">Edit</a>
                                <form action="{{ route('admin.reviews.destroy', $rev->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this review?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-red-600 hover:bg-red-500 text-white rounded-lg text-xs font-medium transition">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-neutral-500 text-sm">
                                No reviews found. Add client reviews to show on the website.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection