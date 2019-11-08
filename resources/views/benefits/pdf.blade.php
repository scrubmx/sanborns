<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>Imprime tu Beneficio</title>
        <link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800' rel='stylesheet' type='text/css'>
    </head>
    <body style="font-family: 'Open Sans', sans-serif;">
        <table cellpadding="0" cellspacing="0" style="width: 100%;">
            <tr>
                <th><img src="{{ public_path('images/logo.png') }}" style="margin-right: 50px; margin-bottom: 10px; width: 200px;"></th>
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
                        <img src="{{ $benefit->present()->pdf_image }}">
                    </th>
                    <th style="padding: 30px 8px 8px; width: 430px; vertical-align: top;">
                        <p style="font-size: 13px; font-weight: normal; margin: 0;">
                            <span style="font-weight: bold; margin-right: 24px;">Beneficio:</span>
                            <span>{{ $benefit->present()->discount }}</span>
                        </p>
                        <p style="font-size: 13px; font-weight: normal; margin: 0;">
                            <span style="font-weight: bold; margin-right: 41px">Cliente:</span>
                            <span>{{ $user->present()->name }}</span>
                        </p>
                        <p style="font-size: 13px; font-weight: normal; margin: 0;">
                            <span style="font-weight: bold; margin-right: 43px">Válido:</span>
                            <span>{{ $benefit->present()->expires_at }}</span>
                        </p>
                        <p style="font-size: 13px; font-weight: normal; margin: 0;">
                            <span style="font-weight: bold; margin-right: 20px;">Cobertura:</span>
                            <span>{{ $benefit->present()->cities }}</span>
                        </p>
                    </th>
                </tr>
            </tbody>
        </table>
        <table cellpadding="0" cellspacing="0" style="margin: 30px 0 0 0; width: 100%;">
            <tbody>
                <tr>
                    <td>
                        <p style="font-size: 18px; font-weight: bold; margin: 0;">Legales</p>
                        <div style="font-size: 13px;">{!! $benefit->present()->legal !!}</div>
                        <p style="font-size: 12px; font-weight: bold; margin-top: 10px;">Copyright© Círculo Plus Sanborns {{ date('Y') }}. Derechos Reresrvados</p>
                    </td>
                </tr>
            </tbody>
        </table>
    </body>
</html>
