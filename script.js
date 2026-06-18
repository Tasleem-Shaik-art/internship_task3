document.querySelector("form").addEventListener("submit",function(e){

let password=document.querySelector("input[type=password]").value;

if(password.length<6){

alert("Password must contain minimum 6 characters");

e.preventDefault();

}

});