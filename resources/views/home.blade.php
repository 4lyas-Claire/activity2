<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
</head>
<body>
    <form></form>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('contact') }}">Contact Us</a>
        <a href="{{ route('login') }}">Login</a>
        <h1>Welcome to My Laravel Website!</h1>
        <p>This is the home page of our sample Laravel application</p>
        <p>Explore our website using the navigation menu above</p>
       
        <a href="{{ route('about') }}">Learn more About us</a>
</body>
</html>