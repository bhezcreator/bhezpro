<h2>{{ $data['title'] }}</h2>

<p><strong>Expéditeur :</strong> {{ $userEmail }}</p>
<p><strong>Objet :</strong> {{ $data['subject'] }}</p>

<hr>

@foreach ($data['details'] as $label => $value)
    <p>
        <strong>{{ $label }} :</strong><br>
        {!! nl2br(e($value ?: 'Non renseigné')) !!}
    </p>
@endforeach
