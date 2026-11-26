 
function validateForm() {

    let u = document.getElementById("username").value;
    let e = document.getElementById("email").value;
    let p = document.getElementById("password").value;
    let c = document.getElementById("confirm").value;
    let ph = document.getElementById("phone").value;

    if (u == "" || e == "" || p == "" || c == "" || ph == "") {
        alert("All fields are required");
        return false;
    }
   let emailPattern=/[a-zA-Z0-9._%+-]+@[a-z.-]+\.[a-z]{3,3}$/;
   
    if (!emailPattern.test(e)) {
        alert("Enter a valid email");
        return false;
    }
    if(p.lenght<8){
        alert("enter password atleast 8 characters");
        return false;
    }
    if (p != c) {
        alert("Passwords do not match");
        return false;
    }
    let phonePattern = /^[0-9]{10}$/;

    if (!phonePattern.test(ph)) {
        alert("Phone number must contain exactly 10 digits");
        return false;
    }
    alert("Registration successful!");
    return false;
}