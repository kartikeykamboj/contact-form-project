let msg = document.getElementById("message");
let counter = document.getElementById("counter");

msg.addEventListener("input", () => {
    counter.innerText = `${msg.value.length} / 200`;
});

document.getElementById("form").addEventListener("submit", function(e){

    let valid = true;

    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let message = msg.value.trim();

    let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    let phonePattern = /^[0-9]{10}$/;

    document.getElementById("nameError").innerText = "";
    document.getElementById("emailError").innerText = "";
    document.getElementById("phoneError").innerText = "";
    document.getElementById("msgError").innerText = "";

    if(name === ""){
        document.getElementById("nameError").innerText = "Name is required";
        valid = false;
    } else if(name.length < 3){
        document.getElementById("nameError").innerText = "Minimum 3 characters required";
        valid = false;
    }

    if(email === ""){
        document.getElementById("emailError").innerText = "Email is required";
        valid = false;
    } else if(!email.match(emailPattern)){
        document.getElementById("emailError").innerText = "Invalid email format";
        valid = false;
    }

    if(phone !== "" && !phone.match(phonePattern)){
        document.getElementById("phoneError").innerText = "Enter valid 10-digit number";
        valid = false;
    }

    if(message === ""){
        document.getElementById("msgError").innerText = "Message is required";
        valid = false;
    } else if(message.length < 5){
        document.getElementById("msgError").innerText = "Minimum 5 characters required";
        valid = false;
    } else if(message.length > 200){
        document.getElementById("msgError").innerText = "Max 200 characters allowed";
        valid = false;
    }

    if(!valid){
        e.preventDefault();
    }
});