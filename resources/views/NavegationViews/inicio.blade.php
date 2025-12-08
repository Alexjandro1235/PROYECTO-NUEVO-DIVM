<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inico</title>
    <link rel="stylesheet" href="{{ asset('css/inicio.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
</head>
<body>
     @include('NavegationViews.header')

     
  <main class="page">
    <div class="carrusel-container">
        <div class="carrusel">
            <div class="slide active">
                <img src="{{ asset('img/j6.jpg') }}" alt="Slide 1">
            </div>
            <div class="slide">
                <img src="{{ asset('img/j4.jpg') }}" alt="Slide 2">
            </div>
            <div class="slide">
                <img src="{{ asset('img/j5.jpg') }}" alt="Slide 3">
            </div>
            
            <button class="prev">&#10094;</button>
            <button class="next">&#10095;</button>
        </div>
    </div>
  </main>

    

    <script src="{{ asset('js/inicio.js') }}"></script>
</body>
</html>
