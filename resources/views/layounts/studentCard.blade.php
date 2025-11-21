<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        @page {
            size: A4;
            margin: 7px;
        }
        body {
            font-family: Vegur, 'PT Sans', Verdana, sans-serif;
            /* background: red;*/
        }
        .container {
            width: 800px; /* Ancho del contenedor */
            margin: 0 auto; /* Centrar el contenedor */
            /* background: black; /* Fondo del contenedor */
            /*text-align: center; /* Alinear contenido al centro */
        }
        .carnet {
            width: 375px; /* Ancho del carnet */
            height: 250px; /* Altura del carnet */
            /*background: yellow; /* Fondo del carnet */
            margin: 5px 0px 5px 5px; /* Espacio entre carnets */
            display: inline-block; /* Permite que los carnets se alineen en línea */
            vertical-align: top; /* Alinear los elementos en la parte superior */
            box-sizing: border-box; /* Incluir padding y border en el tamaño */
            border:1px solid black;
            border-radius:5px;
        }
        .head-carnet {
            color:white;
            height: 35px;
            background: #000066;
            text-align: center;
            padding: 5px;
            display: flex; /* Add display: flex */
            align-items: center; /* Center vertically */
        }

        .content-carnet{
            position: relative;
            top: -10px;
            height:150px;
            text-align:center;
            padding:5px;
        }

        .footer-carnet{
            color:white;
            height:35px;
            background:#000066;
            padding:5px;
            /* Centra verticalmente */
        }
        .top{
            position:relative;
            top:-10px;
            text-align: center;       /* Centra el texto horizontalmente */
        }
        .qr{
            width:100px;
            height:100px;
            position: relative;
            float: left;
            top:20px;
            border:1px solid black;
        }
        .info{ 
            padding:5px;
            text-align: left; 
            width:250px;
            height:150px;
            position:relative;
            float:right;
        }
        .content-text{
            border-bottom: 1px solid #000066;
        }
    </style>
</head>

<body>
    <section class="container">
        @foreach($qrcodes as $qrcode)
        <div class="carnet">
            <div class="head-carnet"><p class="top">{{strtoupper($qrcode['student']->name)}} {{strtoupper($qrcode['student']->last_name)}}</p></div>
            <div class="content-carnet">
                <div class="qr"><img src="data:image/png;base64, {!! base64_encode($qrcode['qrcode']) !!} "></div>
                <div class="info">
                    <p class="content-text"><b>DNI: </b>{{$qrcode['student']->dni}} </p>
                    <p class="content-text"><b>CELULAR: </b> {{$qrcode['student']->phone}}</p>
                    <p class="content-text"><b>CORREO: </b>{{$qrcode['student']->email}} </p>
                    <p class="content-text"><b>GRADO Y SECCION: </b>{{$qrcode['student']->degree->abbreviation}}{{$qrcode['student']->section->name}}</p>
                </div>
            </div>
            <div class="footer-carnet"> <p class="top">SOLARIS ANDAHUAYLAS</p></div>
        </div>
        @endforeach
    </section>
</body>
</html>
