
let img = document.getElementById("img");
let p = document.getElementById("p");

function largeview() {
    img.width = 400;
    img.height = 350;

    p.innerHTML = "<b>Product Name:</b> IPhone 17pro<br>" +
                  "<b>Display:</b> Dynamic AMOLED Display<br>" +
                  "<b>Camera:</b> 50 MP Camera<br>" +
                  "<b>Battery:</b> 4000 mAh<br>" +
                  "<b>Price:</b> Rs. 1,65,000";
}

function normalview() {
    img.width = 250;
    img.height = 200;

    p.innerHTML = "<b>Product Name:</b>IPhone 17pro";
}

img.addEventListener("mouseover", largeview);
img.addEventListener("mouseout", normalview);
