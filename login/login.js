let eye = document.querySelector('i');
let pass = document.querySelector('#pass');
let mobile = document.querySelector('.mob');

let alertin= document.querySelector('.mobile')
let form = document.querySelector('form');

/* password shower */
eye.addEventListener("click", () => {
    if (pass.type == "password") {
        pass.type = "text";
        eye.classList = "fa-solid fa-eye";
        eye.title = "hide password";
    }
    else if (pass.type == "text") {
        pass.type = "password";
        eye.classList = "fa-solid fa-eye-slash";
        eye.title = "show password";
    }
})

/* mobile */
mobile.addEventListener("keyup", ()=>{
    let regex=/^[0-9]{10}$/;
    let value=mobile.value;
    if(regex.test(value)){
        console.log("valid");
        alertin.style.display="";
    }
    else{
        console.log("not-valid");
        alertin.style.display="block";
    }
})

form.addEventListener("submit",(e)=>{
    let regex=/^[0-9]{10}$/;
    let value= mobile.value;
    if(!regex.test(value)){
        e.preventDefault();
    }
})