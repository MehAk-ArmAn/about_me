// pop-up alert box
alert("Java Script is alive!                                                          ~ Meee-hAk !");

// log something to console
console.log("Hello from JavaScript & Meee(hAk)!");

document.getElementById("js").addEventListener("click", function() {
    let div = document.getElementById("change"); //variable of "div" assigned to the id of the main div
    div.innerHTML = "Thanks for reading — you officially know more about me, and it was nice knowing u too!  :) ";
    div.classList.add("js_class"); // ✨ adds the CSS class
} )