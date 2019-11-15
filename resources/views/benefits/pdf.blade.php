<!DOCTYPE html>
<html lang="es">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>Círculo Plus Sanborns »  {{ $benefit->present()->title }}</title>
        <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800' type='text/css'>
    </head>
    <body style="font-family: 'Open Sans', sans-serif;">
        <table cellpadding="0" cellspacing="0" style="width: 100%;">
            <tr>
                <th><img src="{{ public_path('images/logo.png') }}" style="margin-right: 50px; margin-bottom: 10px; width: 200px;" alt="Círculo Plus Sanborns"></th>
                <th style="text-align: right;"><h3 style="color: #3b3b3d; display: inline;">Beneficio</h3></th>
            </tr>
        </table>
        <table cellpadding="0" cellspacing="0" style="width: 100%;">
            <tbody>
                <tr>
                    <th>
                        <p style="font-size: 20px; margin-bottom: 5px; margin-top: 15px; text-transform: uppercase;">{{ $benefit->present()->title }}</p>
                    </th>
                </tr>
                <tr>
                    <th>
                        <div style="font-size: 13px; font-weight:100; line-height: 1; margin-bottom: 20px;">{{ $benefit->present()->excerpt }}</div>
                    </th>
                </tr>
            </tbody>
        </table>
        <table cellpadding="0" cellspacing="0" style="margin-top: 10px; width: 100%;">
            <tbody>
                <tr>
                    <th>
                        <img src="{{ $benefit->present()->image_index }}" alt="{{ $benefit->present()->title }}" style="border-radius: 15px">
                    </th>
                    <th style="padding: 15px; width: 430px; vertical-align: top;">
                        <h3>{{ $user->present()->name }}</h3>
                        <table style="font-size: 13px; font-weight: normal;">
                            <tr>
                                <th style="padding-right: 15px;">Descripción</th>
                                <td>{{ $benefit->present()->discount }}</td>
                            </tr>
                            <tr>
                                <th style="padding-right: 15px;">Válido hasta</th>
                                <td>{{ $benefit->present()->expires_at }}</td>
                            </tr>
                            <tr>
                                <th style="padding-right: 15px;">Cobertura</th>
                                <td>{{ $benefit->present()->cities }}</td>
                            </tr>
                        </table>
                    </th>
                </tr>
            </tbody>
        </table>
        <table cellpadding="0" cellspacing="0" style="margin: 30px 0 0 0; width: 100%;">
            <tbody>
                <tr>
                    <td>
                        <div style="font-size: 10px;">{!! $benefit->present()->legal !!}</div>
                        <p style="font-size: 12px; font-weight: bold; margin-top: 10px;">Copyright &copy; {{ config('app.name') }} {{ now()->format('Y') }}. Derechos Reservados</p>
                    </td>
                </tr>
            </tbody>
        </table>
    </body>
</html>
