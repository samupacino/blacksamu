
document.getElementById("form_login").addEventListener("submit", function(event){
    event.preventDefault();
    var email = document.getElementById("username").value;
    var password = document.getElementById("password").value;
    
    var data = {
        email: email,
        password: password
    };
    var datos = new FormData(document.getElementById("form_login"));

    fetch("login.php?login", {
        method: "POST",
        body: datos,//JSON.stringify(datos),
        headers: {
            //"Content-Type": "application/json"
        }
    }).then(respuesta => respuesta.json()) 
     
    .then(respuesta=>{
  
 
        if(respuesta.status == 'success'){
            window.location.href = "main.php";
        }else{
            alert(respuesta.message);
        }
    })
    .catch(error => {
        alert("Error de red o JSON:", error);
        alert("Error inesperado. Intenta más tarde.");
    });


});