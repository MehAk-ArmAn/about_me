<!-- resources/views/about.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me</title>

    <!-- Link CSS -->
    <link rel="stylesheet" href="{{ asset('css/about_me.css') }}">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/pumpkin.png') }}">
    
    <!-- Link JS -->
    <script src="{{ asset('js/about_me.js') }}" defer></script>
</head>
<body>

<div class="Me" id="change">
    <h1 class="title">{{ $name }}</h1>
    <h4>Creative thinker · Designer · Learner</h4>
    <img src="{{ asset('images/pfp.jpg') }}" alt="red" width="190px" class="me_img">

    <h2 class="name">About Me</h2>
    <p>Hi! My name is {{ $name }}. I'm a really creative person who enjoys learning new things...</p>

    <div>
        <h3 class="hobs">My hobbies :3</h3> <!-- title -->
        @foreach ($hobbies as $hobby)
        <li class="hobs_list">{{ $hobby }}</li>
        @endforeach

        <h3 class="i_title">What I Do ⚡</h3> <!-- title -->
        @foreach ($is as $i)
        <li class="i_list">{{ $i }}</li>
        @endforeach

        <h3 class="facts_title">Fun Facts 😎</h3>
        @foreach ($facts as $fact)
        <li class="facts_list">{{ $fact }}</li>
        @endforeach
        
        <h3 class="connect_title">Let's Connect 🌐</h3>
        <p class="connect_subtitle">Wanna talk or collab? Hit me up!</p>
        <p class="connect_links">
            📧 <a href="mailto:mehakarmaan1@gmail.com">mehakarmaan1@gmail.com</a> <br>
            🔗 <a href="https://www.linkedin.com/in/mehak-arman-29429b383/" target="_blank">LinkedIn</a> |
            <a href="https://github.com/MehAk-ArmAn" target="_blank">GitHub</a>
        </p>
    </div>

    <h3 class="form_title">Now I would like to know a little bit about you too '-'</h3>
    
    <form class="form" onsubmit="alert('Thank You! It was knowing You !'); return true;">
        <label for="fname">First name:</label><br>
        <input type="text" id="fname" name="fname"><br>
        <label for="lname">Last name:</label><br>
        <input type="text" id="lname" name="lname"><br><br>
        <input type="submit" value="Submit">
    </form>

    <button type="button" id="js">Click Me!</button>
</div>

</body>
</html>
