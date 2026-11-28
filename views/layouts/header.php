<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ title }}</title>
    <link rel="stylesheet" href="{{asset}}/css/style.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="{{base}}/">Home</a></li>
            <li><a href="{{base}}/clients">Clients</a></li>
            {# Lien visible seulement pour l'admin. #}
            {% if session.user_privilege == 1 %}
            <li><a href="{{base}}/user/create">New User</a></li>
            {% endif %}
            {# Login si personne n'est connecté, sinon Logout. #}
            {%if guest %}
            <li><a href="{{base}}/login">Login</a></li>
            {% else %}
            <li><a href="{{base}}/logout">Logout</a></li>
            {% endif %}
        </ul>
    </nav>
    <main>
    Bonjour {{ session.user_name}}
