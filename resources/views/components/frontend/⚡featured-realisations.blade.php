<?php

use App\Models\Realization;
use Livewire\Component;

new class extends Component {
    public function with(): array
    {
        return [
            'realisations' => Realization::query()->where('is_published', true)->orderByDesc('completed_at')->orderBy('sort_order')->with('images')->limit(2)->get(),
        ];
    }
};
?>

<!-- PORTFOLIO -->
<section class="portfolio section-padding">
    <div class="container">

        <div class="section-heading reveal">
            <div>
                <span class="section-label">04 / NOS RÉALISATIONS</span>
                <h2>Le digital en <span>action.</span></h2>
            </div>

            <a href="{{ url('/realisations') }}" wire:navigate class="text-link">
                Voir tous les projets
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
        </div>

        <div class="portfolio-grid">

            @forelse ($realisations as $realisation)
                <article class="project-card reveal">

                    <div class="project-image">

                        @if ($realisation->images->isNotEmpty())
                            <img src="{{ asset('storage/' . $realisation->images->first()->image) }}"
                                alt="{{ $realisation->title }}" loading="lazy">
                        @else
                            <span class="project-placeholder">
                                {{ strtoupper($realisation->category ?? 'PROJECT') }}
                            </span>
                        @endif

                    </div>

                    <div class="project-info">
                        <div>
                            <h3>{{ $realisation->title }}</h3>
                            <p>{{ $realisation->category }}</p>
                        </div>

                        <a href="{{ url('/realisations/' . $realisation->slug) }}" wire:navigate
                            aria-label="Voir {{ $realisation->title }}">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>

                </article>
            @empty
                <p>Aucune réalisation disponible pour le moment.</p>
            @endforelse

        </div>
    </div>
</section>
