let form = document.querySelector('form');

let mobile = document.querySelector('.mob');

form.addEventListener("submit",(e)=>{
    let regex=/^[0-9]{10}$/;
    let value= mobile.value;
    if(!regex.test(value)){
        e.preventDefault();
        alert("Enter valid mobile number");
    }
})