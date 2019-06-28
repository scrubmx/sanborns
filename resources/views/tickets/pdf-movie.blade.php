<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>Imprime tu Boleto</title>
        <link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800' rel='stylesheet' type='text/css'>
        <style type="text/css">
            body { width:100% !important; padding:0; margin:0; font-family: 'Open Sans', sans-serif; }
            p { font-family: "Open Sans", arial, sans-serif; }
        </style>
    </head>
    <body>
        <div>
            <img src="{{ asset('images/movie/pdf.jpg') }}" style="left: 0; position: absolute; right: 0; width: 100%;">
            <div style="bottom: 50px; position: absolute; right: 0; text-align: right;">
                <p style="margin-bottom: 60px; text-align: center; width: 272px;">{{ $ticket->present()->valid_to }}</p>
                <p style="text-align: center; width: 272px;">{{ $ticket->code }}</p>
            </div>
        </div>
    </body>
</html>
