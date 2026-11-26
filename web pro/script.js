
 function showalert(){
     let n = document.getElementById("name").value
    alert("User Registered" +" " +n);
   
 }

 
function validateForm() {

    let u = document.getElementById("username").value.trim();
    let e = document.getElementById("email").value.trim();
    let p = document.getElementById("password").value;
    let c = document.getElementById("confirm").value;
    let ph = document.getElementById("phone").value.trim();

    
    if (u == "" || e == "" || p == "" || c == "" || ph == "") {
        alert("All fields are required");
        return false;
    }

  
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(e)) {
        alert("Enter a valid email");
        return false;
    }

    
    if (p.length < 8) {
        alert("Password must be at least 8 characters");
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
