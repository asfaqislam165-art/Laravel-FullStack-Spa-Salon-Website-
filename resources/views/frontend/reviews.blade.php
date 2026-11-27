@extends('layouts.app')

@section('content')
<section class="py-12 bg-neutral-950 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center space-y-2">
            <h2 class="text-3xl font-serif text-brand-pink">What Our Clients Say</h2>
            <p class="text-neutral-400 text-sm">Read genuine feedback from our valued spa and salon guests.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($reviews as $rev)
                <div class="group bg-neutral-900 border border-neutral-800 hover:border-brand-pink/50 hover:-translate-y-1 p-6 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 space-y-4 flex flex-col justify-between">
                    <div class="space-y-4">
                        <!-- Star Rating -->
                        <div class="text-amber-400 text-sm w-fit transition-transform duration-200 group-hover:scale-105">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $rev->rating) ★ @else <span class="text-neutral-700">★</span> @endif
                            @endfor
                        </div>

                        <!-- Comment -->
                        <p class="text-neutral-300 group-hover:text-neutral-200 transition-colors duration-200 text-sm leading-relaxed italic">
                            "{{ $rev->comment }}"
                        </p>
                    </div>

                    <!-- Client Info -->
                    <div class="flex items-center gap-3 pt-4 border-t border-neutral-800 transition-transform duration-200 group-hover:translate-x-0.5">
                        @if($rev->image)
                            <img src="{{ asset('storage/' . $rev->image) }}"
                                 alt="{{ $rev->name }}"
                                 class="w-11 h-11 rounded-full object-cover border border-neutral-700 group-hover:border-brand-pink/60 group-hover:scale-105 transition-all duration-200">
                        @else
                            <div class="w-11 h-11 rounded-full bg-neutral-800 flex items-center justify-center text-brand-pink font-bold border border-neutral-700 group-hover:border-brand-pink/60 group-hover:scale-105 transition-all duration-200">
                                {{ substr($rev->name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <h4 class="text-white font-semibold text-sm group-hover:text-brand-pink transition-colors duration-200">
                                {{ $rev->name }}
                            </h4>
                            <span class="text-xs text-neutral-500">Verified Client</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-neutral-500 text-sm">
                    No reviews published yet.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection