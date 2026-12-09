<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Notification</title>
</head>
<body style="font-family: Arial, sans-serif;">

<div style="background-color: #f4f4f4; padding: 20px;">
    <h2 style="color: #333;">Account Status Notification</h2>
    <p>
        Cher {{ $data->name }},
    </p>
    <p>
        Nous souhaitons vous informer du changement de statut de votre compte :
    </p>
    <ul>
        <li><strong>Nom:</strong> {{ $data->name }}</li>
        <li><strong>Télephone:</strong> {{ $data->phone }}</li>
        <li><strong>Fix:</strong> {{ $data->fix }}</li>
        <li><strong>email:</strong> {{ $data->email }}</li>
        <li><strong>Matricule Fiscale:</strong> {{ $data->mat_fiscale }}</li>
        <li><strong>Status:</strong>
            @if($data->status == 0)
                <span style="color: green;">Acceptée</span>
            @elseif($data->status == 1)
                <span style="color: orange;">En attent</span>
            @elseif($data->status == 2)
                <span style="color: red;">Réfusée</span>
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
