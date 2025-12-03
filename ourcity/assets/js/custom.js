function readMoreLess(id) {
    var dots = document.getElementById("dots"+id+"");
    var moreText = document.getElementById("more"+id+"");
    var lessText = document.getElementById("less"+id+"");
    var btnText = document.getElementById("myBtn"+id+"");
  
    if (dots.style.display === "none") {
        lessText.style.display = "inline";
      dots.style.display = "inline";
      btnText.innerHTML = "Read more"; 
      moreText.style.display = "none";
    } else {
        lessText.style.display = "none";
      dots.style.display = "none";
      btnText.innerHTML = "Read less"; 
      moreText.style.display = "inline";
    }
  }