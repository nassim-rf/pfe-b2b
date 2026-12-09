<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reclamation Notification</title>
</head>
<body style="font-family: Arial, sans-serif;">

<div style="background-color: #f4f4f4; padding: 20px;">
    <h2 style="color: #333;">Réclamation Notification</h2>
    <p>
        Cher {{ $data->user->name }},
    </p>
    <p>
        Nous souhaitons vous informer du changement de statut de votre réclamation :
    </p>
    <ul>
        <li><strong>Title:</strong> {{ $data->title }}</li>
        <li><strong>Description:</strong> {{ $data->description }}</li>
        <li><strong>Status:</strong>
            @if($data->status == 0)
                <span style="color: orange;">En attent</span>
            @elseif($data->status == 1)
                <span style="color: red;">Réfusée</span>
            @elseif($data->status == 2)
                <span style="color: green;">Acceptée</span>
            @endif
        </li>
    </ul>
    <p>
        Merci pour votre attention.
    </p>
    <p>
        Avec Respect,<br>
        Tunisair Team
    </p>
</div>

</body>
</html>
