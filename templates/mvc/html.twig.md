{% extends 'base.html.twig' %}

{% block body %}
<h1>API Dokumentation</h1>
<p>Här finns alla JSON-routes på denna webbplats:</p>

    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f0f0f0;">
                <th style="padding: 10px; border: 1px solid #ddd;">Route</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Beskrivning</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Testa</th>
            </tr>
        </thead>
        <tbody>
            {% for route in routes %}
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd;"><code>{{ route.path }}</code></td>
                    <td style="padding: 10px; border: 1px solid #ddd;">{{ route.description }}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">
                        <a href="{{ route.path }}">Testa</a>
                    </td>
                </tr>
            {% endfor %}
        </tbody>
    </table>

{% endblock %}
