<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>Imprime tu Boleto</title>
        <link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800' rel='stylesheet' type='text/css'>
    </head>
    <body style="font-family: 'Open Sans', sans-serif;">
        <table cellpadding="0" cellspacing="0" style="width: 100%;">
            <tr>
                <th><img src="{{ public_path('images/logo.png') }}" style="margin-right: 50px; margin-bottom: 10px; width: 200px;"></th>
                <th style="text-align: right;"><h3 style="color: #3b3b3d; display: inline;">Boleto</h3></th>
            </tr>
        </table>
        <table cellpadding="0" cellspacing="0" style="width: 100%;">
            <tbody>
                <tr>
                    <th>
                        <p style="font-size: 20px; margin-bottom: 10px; margin-top: 15px; text-transform: uppercase;">{{ $ticket->present()->title }}</p>
                        <p style="color: #414042; font-size: 18px; margin: 0 0 5px; text-transform: uppercase;">{{ $ticket->present()->city }}, {{ $ticket->present()->venue }}</p>
                        <p style="color: #58595b; font-size: 18px; margin: 0 0 5px; text-transform: uppercase;">{{ $ticket->present()->event_date }} | {{ $ticket->present()->event_time }}</p>
                        <p style="color: #58595b; margin: 0 0 15px;">Este es tu boleto para presentar en la entrada del evento.</p>
                        <p style="font-size: 18px;">Información de tu boleto</p>
                    </th>
                </tr>
            </tbody>
        </table>
        <table cellpadding="0" cellspacing="0" style="width: 100%;">
                <tbody>
                    <tr>
                        <th style="width: 200px;">
                            <p style="margin: 0 0 5px;">Zona:</p>
                            <p style="font-size: 13px; font-weight: 100; margin: 0 0 5px;">{{ $folio->zone }}</p>
                        </th>
                        <th style="width: 200px;">
                            <p style="margin: 0 0 5px;">Entrada / Puerta:</p>
                            <p style="font-size: 13px; font-weight: 100; margin: 0 0 5px;">{{ $folio->access }}</p>
                        </th>
                        <th style="width: 200px;">
                            <p style="margin: 0 0 5px;">Asiento:</p>
                            <p style="font-size: 13px; font-weight: 100; margin: 0 0 5px;">{{ $folio->seat }}</p>
                        </th>
                        <th style="width: 200px;">
                            <p style="margin: 0 0 5px;">Precio:</p>
                            <p style="font-size: 13px; font-weight: 100; margin: 0 0 5px;">{{ $folio->price }}</p>
                        </th>
                    </tr>
                </tbody>
            </table>
        <table cellpadding="0" cellspacing="0" style="margin-top: 10px; width: 100%;">
            <tbody>
                <tr>
                    <th>
                        <p style="font-size: 18px; font-weight: bold; margin: 0;">Descripción del boleto</p>
                        <div style="font-size: 13px; font-weight:100; line-height: 1; margin-bottom: 20px;">{!! $ticket->present()->content !!}</div>
                    </th>
                </tr>
            </tbody>
        </table>
        <table cellpadding="0" cellspacing="0" style="width: 100%;">
            <tbody>
                <tr>
                    <td>
                        <p style="font-size: 18px; font-weight: bold; margin: 0;">Legales</p>
                        <div style="font-size: 13px;">{!! $ticket->present()->legal !!}</div>
                        <p style="font-size: 12px; font-weight: bold; margin-top: 10px;">Copyright© Círculo Plus Sanborns {{ date('Y') }}. Derechos Reresrvados</p>
                    </td>
                </tr>
            </tbody>
        </table>
    </body>
</html>
