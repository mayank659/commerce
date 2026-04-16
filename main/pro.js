let img = document.querySelector(".img");

let btn = document.querySelector('.btnbuy');



btn.addEventListener("click",function(){
    let value = this.dataset.name;
    window.location.href = "../buy/buy.php?value=" + value;
})


img.addEventListener("mousemove",(e)=>{
    let position = img.getBoundingClientRect();
    let x = (e.clientX - position.left)/position.width * 100;
    let y = (e.clientY - position.top)/position.height * 100;
    img.style.transformOrigin= x + "%" + y + "%";
    img.style.transform="scale(3)";

})

img.addEventListener("mouseleave",()=>{
    img.style.transform= "scale(1)";
})