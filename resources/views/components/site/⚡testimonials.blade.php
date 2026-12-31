<?php

use App\Models\Testimonial;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('components.layouts.public')] #[Title('Témoignages — BHEZPRO')] class extends Component {
    public function with(): array
    {
        return [
            'testimonials' => Testimonial::query()->where('is_published', true)->orderBy('sort_order')->latest()->get(),
        ];
    }
};
?>

<main>

    {{-- HERO --}}
    <section class="testimonials-hero">
        <div class="container reveal">

            <span class="section-tag">TÉMOIGNAGES</span>

            <h1>
                La parole à nos <span>clients.</span>
            </h1>

            <p>
                Découvrez les retours de celles et ceux qui nous ont confié leurs projets.
            </p>

            <div class="testimonials-breadcrumb">
                <a href="{{ url('/') }}">Accueil</a>
                <span>/</span>
                <span>Témoignages</span>
            </div>

        </div>
    </section>


    {{-- TÉMOIGNAGES --}}
    <section class="testimonials-section section-padding">
        <div class="container">

            <div class="testimonials-heading reveal">
                <span class="section-tag">LEURS RETOURS</span>
                <h2>
                    Des projets, des <span>expériences.</span>
                </h2>
            </div>

            <div class="testimonials-grid">

                @forelse ($testimonials as $testimonial)

                    <article class="testimonial-card reveal">

                        @if ($testimonial->is_featured)
                            <span class="testimonial-tag">
                                Témoignage à la une
                            </span>
                        @endif

                        <blockquote>
                            <p>{{ $testimonial->content }}</p>
                        </blockquote>

                        @if ($testimonial->rating)
                            <div class="testimonial-rating" aria-label="Note : {{ $testimonial->rating }} sur 5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span>{{ $i <= $testimonial->rating ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                        @endif

                        <div class="testimonial-author">

                            @if ($testimonial->avatar)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($testimonial->avatar) }}"
                                    alt="{{ $testimonial->client_name }}" class="testimonial-avatar">
                            @else
                                <span class="testimonial-avatar" aria-hidden="true">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($testimonial->client_name, 0, 1)) }}
                                </span>
                            @endif

                            <div>
                                <strong>{{ $testimonial->client_name }}</strong>

                                <small>
                                    {{ $testimonial->position }}

                                    @if ($testimonial->position && $testimonial->company)
                                        ,
                                    @endif

                                    {{ $testimonial->company }}
                                </small>
                            </div>

                        </div>

                    </article>

                @empty

                    <div class="testimonials-empty">
                        <p>
                            Aucun témoignage n'est disponible pour le moment.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>
    </section>


    <!-- CTA -->
    <section class="quote-cta">

        <div class="container quote-cta-content reveal">

            <span class="section-tag">
                UNE QUESTION AVANT DE COMMENCER ?
            </span>

            <h2>
                Parlons directement
                <span>de votre idée.</span>
            </h2>

            <p>
                Notre équipe est disponible pour répondre à vos questions
                et vous orienter dans votre projet.
            </p>

            <a href="{{ url('/contact') }}" wire:navigate class="btn btn-light">
                Nous contacter <span>→</span>
            </a>

        </div>

    </section>


</main>
