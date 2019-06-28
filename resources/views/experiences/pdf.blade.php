<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>Imprime tu Experiencia</title>
        <link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800' rel='stylesheet' type='text/css'>
    </head>
    <body style="font-family: 'Open Sans', sans-serif;">
        <table cellpadding="0" cellspacing="0" style="width: 100%;">
            <tr>
                <th><img src="{{ public_path('images/logo.png') }}" style="margin-right: 50px; margin-bottom: 10px; width: 200px;"></th>
                <th style="text-align: right;"><h3 style="color: #3b3b3d; display: inline;">Experiencia</h3></th>
            </tr>
        </table>
        <table cellpadding="0" cellspacing="0" style="width: 100%;">
            <tbody>
                <tr>
                    <th>
                        <p style="font-size: 18px; margin-bottom: 10px; margin-top: 15px;">{{ $experience->present()->title }}</p>
                    </th>
                </tr>
                <tr>
                    <th>
                        <div style="font-size: 13px; font-weight:100; margin-bottom: 20px;">
                            {!! $experience->present()->content !!}
                        </div>
                    </th>
                </tr>
                <tr>
                    <th>
                        <p style="font-size: 16px; font-weight: bold; margin: 0 0 15px 0;">Datos de la experiencia</p>
                        <img src="https://placehold.it/400x275">
                    </th>
                </tr>
            </tbody>
        </table>
        <table cellpadding="0" cellspacing="0" style="margin-top: 20px; width: 100%;">
            <tbody>
                <tr>
                    <td style="width: 250px;">
                        <p style="font-size: 13px; font-weight: normal; margin: 0 0 5px 0;"><strong style="color: #3b3b3d;">Cliente: </strong></p>
                    </td>
                    <td>
                        <p style="font-size: 13px; font-weight: normal; margin: 0 0 5px 0;">{{ $user->present()->name }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="width: 250px;">
                        <p style="font-size: 13px; font-weight: normal; margin: 0 0 5px 0;"><strong style="color: #3b3b3d;">Vigencia de la experiencia: </strong></p>
                    </td>
                    <td>
                        <p style="font-size: 13px; font-weight: normal; margin: 0 0 5px 0;">{{ $experience->present()->valid_to }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="width: 250px;">
                        <p style="font-size: 13px; font-weight: normal; margin: 0 0 5px 0;"><strong style="color: #3b3b3d;">Lugar de la experiencia: </strong></p>
                    </td>
                    <td>
                        <p style="font-size: 13px; font-weight: normal; margin: 0 0 5px 0;">{{ $experience->present()->city }}</p>
                    </td>
                </tr>
                <tr>
                    <td style="width: 250px;">
                        <p style="font-size: 13px; font-weight: normal; margin: 0 0 5px 0;"><strong style="color: #3b3b3d;">Dirección de la experiencia: </strong></p>
                    </td>
                    <td>
                        <p style="font-size: 13px; font-weight: normal; margin: 0 0 5px 0;">{{ $experience->present()->venue }}</p>
                    </td>
                </tr>
            </tbody>
        </table>
        <table cellpadding="0" cellspacing="0" style="margin: 30px 0 0 0; width: 100%;">
            <tbody>
                <tr>
                    <td>
                        <p style="font-size: 16px; font-weight: bold; margin: 0;">Términos y condiciones de la experiencia</p>
                        <div style="font-size: 12px; margin-top: 15px;">
                            {!! $experience->present()->legal !!}
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </body>
</html>
