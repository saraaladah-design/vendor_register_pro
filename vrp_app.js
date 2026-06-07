function login(){

    const email =
    document.getElementById("email").value;

    const password =
    document.getElementById("password").value;

    const error =
    document.getElementById("loginError");

    if(
        email === "admin@joushen.com"
        &&
        password === "12345"
    ){

        window.location.href =
        "vrp_dashboard.html";

    }

    else{

        error.textContent =
        "Invalid email or password";

    }

}