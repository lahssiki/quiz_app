<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body>
    <p>Bonjour {{ $assignment->candidate->prenom }} {{ $assignment->candidate->nom }},</p>

    <p>
        Vous êtes convoqué(e) pour passer le test :
        <strong>{{ $assignment->test->name }}</strong>
    </p>

    <p>
        📅 Date : {{ $assignment->scheduled_at->format('d/m/Y') }} <br>
        ⏰ Heure : {{ $assignment->scheduled_at->format('H:i') }}
    </p>

    <p>
        Le lien du test vous sera envoyé 10 minutes avant l’heure prévue.
    </p>

    <p>Bonne chance.</p>
</body>
</html>
