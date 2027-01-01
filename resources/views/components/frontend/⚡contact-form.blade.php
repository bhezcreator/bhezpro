<?php

use App\Models\Contact;
use Illuminate\Validation\Rule;
use Livewire\Component;

new class extends Component {
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $subject = '';
    public string $message = '';
    public bool $consent = false;

    public array $subjects = ['Création de site web', 'Application web', 'Application mobile', 'UI/UX Design', 'Maintenance', 'Autre demande'];

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', Rule::in($this->subjects)],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'consent' => ['accepted'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Veuillez saisir votre nom.',
            'name.min' => 'Le nom doit contenir au moins 3 caractères.',
            'email.required' => 'Veuillez saisir votre adresse email.',
            'email.email' => "L'adresse email n'est pas valide.",
            'subject.required' => 'Veuillez choisir un sujet.',
            'message.required' => 'Veuillez écrire votre message.',
            'message.min' => 'Le message doit contenir au moins 10 caractères.',
            'consent.accepted' => 'Vous devez accepter pour envoyer le message.',
        ];
    }

    public function submit(): void
    {
        $data = $this->validate();
        unset($data['consent']);

        Contact::create([...$data, 'phone' => $data['phone'] ?: null, 'status' => 'new']);

        $this->reset(['name', 'email', 'phone', 'subject', 'message', 'consent']);

        session()->flash('success', 'Votre message a bien été envoyé.');
    }
};
?>

<form wire:submit="submit" class="contact-form">

    <div class="form-row">
        <div class="form-group">
            <label for="name">Nom complet <i class="fa-solid fa-asterisk" style="color: #ff0000;"></i></label>
            <input type="text" id="name" wire:model="name" placeholder="Votre nom" autocomplete="name">
            @error('name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Adresse email <i class="fa-solid fa-asterisk" style="color: #ff0000;"></i></label>
            <input type="email" id="email" wire:model="email" placeholder="exemple@email.com"
                autocomplete="email">
            @error('email')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="phone">Téléphone</label>
            <input type="tel" id="phone" wire:model="phone" placeholder="+243 ..." autocomplete="tel">
            @error('phone')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="subject">Sujet <i class="fa-solid fa-asterisk" style="color: #ff0000;"></i></label>
            <select id="subject" wire:model="subject">
                <option value="">Choisir un sujet</option>
                @foreach ($subjects as $item)
                    <option value="{{ $item }}">{{ $item }}</option>
                @endforeach
            </select>
            @error('subject')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="form-group">
        <label for="message">Votre message <i class="fa-solid fa-asterisk" style="color: #ff0000;"></i></label>
        <textarea id="message" wire:model="message" rows="5" placeholder="Décrivez-nous votre projet..."></textarea>
        @error('message')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <label class="form-consent">
        <input type="checkbox" wire:model="consent">
        <span>J'accepte que mes informations soient utilisées pour répondre à ma demande.</span>
    </label>
    @error('consent')
        <span class="text-red-500 text-sm">{{ $message }}</span>
    @enderror

    <button type="submit" class="btn btn-primary form-submit" wire:loading.attr="disabled" wire:target="submit">
        <span wire:loading.remove wire:target="submit">Envoyer mon message <span><i
                    class="fa-solid fa-arrow-up-right-from-square"></i></span></span>
        <span wire:loading wire:target="submit">Envoi en cours...</span>
    </button>

    @if (session()->has('success'))
        <p class="form-feedback text-green-600" role="status">{{ session('success') }}</p>
    @endif
</form>
