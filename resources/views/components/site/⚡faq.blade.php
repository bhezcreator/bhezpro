<?php

use App\Models\Faq;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('components.layouts.public')] #[Title('FAQ — BHEZPRO')] class extends Component {
    public function with(): array
    {
        return [
            'faqs' => Faq::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ];
    }
};
?>

<main>

    {{-- HERO --}}
    <section class="faq-hero">
        <div class="container reveal">

            <span class="eyebrow">
                <span class="status-dot"></span>
                FAQ
            </span>

            <h1>
                Vos questions, <span>nos réponses.</span>
            </h1>

            <p>
                L'essentiel à savoir avant de nous confier votre projet.
            </p>

            <div class="faq-breadcrumb">
                <a href="{{ url('/') }}">Accueil</a>
                <span>/</span>
                <span>FAQ</span>
            </div>

        </div>
    </section>


    {{-- QUESTIONS --}}
    <section class="section-padding">
        <div class="container faq-list reveal">

            @forelse ($faqs as $faq)
                <details class="faq-item">
                    <summary>
                        {{ $faq->question }}
                    </summary>

                    <p>
                        {!! nl2br(e($faq->answer)) !!}
                    </p>
                </details>

            @empty

                <div class="faq-empty">
                    <p>
                        Aucune question fréquente n'est disponible pour le moment.
                    </p>
                </div>
            @endforelse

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
