<?php

// This tells PHP where this file lives inside the project
namespace App\Http\Controllers;

// This imports the main Laravel Controller class so we can "extend" it
use App\Http\Controllers\Controller;

// This creates a new controller called AboutController
// Controllers handle requests (like when someone visits a page)
class AboutController extends Controller
{
    // This is a function called "index"
    // Functions inside controllers are like "actions" or "pages"
    public function index()
    {

    // normal PHP variables
    $name = "Mehak Arman" ;
    $hobbies = [
        'Drawing ✏🎨🖼🖌',
        'Sleeping 😴💤',
        'Coding 🖥',
        'Reading 📚📖✨'
    ];
    $is = [
        '💻 Skilled in Coding, Communication, Planning / time & resources management',
        '🎨 Passionate about Arts & Designs, Writing, Reading, etc.',
        '🧠 Currently learning Coding...'
    ];
    $facts = [
        '💧 I can drink lots of water !',
        'My comfort show 📺 is Just Add Magic ✨',
        'If I’m not working, I’m probably sleeping 😴💤'
    ];
    
    // When someone visits '/', show 'view(...)'
    // 'view' grabs a file from resources/views/
    return view('about', compact('hobbies', 'name', 'is', 'facts'));
    // sends data to blade file

    }
}
