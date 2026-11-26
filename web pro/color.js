 function changeColor() {
            let colors = ["Red", "Blue", "Green"];

            let n = Math.floor(Math.random() * colors.length);

            let t = colors[n];

            document.body.style.backgroundColor = t;

            let color = document.getElementById("color").value;

            if(color==t){
                alert("you won the game");
            }
            else{
                alert("Try again");
            }

            
        }