let dot = document.querySelector('.dot');
let menu = document.querySelector('.menu');
let cross = document.querySelector('.cross');
let cancel = document.querySelectorAll('.can');
let order = document.querySelectorAll('.order');


order.forEach(p =>{
    p.style.cursor="pointer";
    p.addEventListener("click", ()=>{
        let cheetah = p.dataset.name;
        window.location.href= "../main/pro.php?name=" + cheetah;
    })
})


cancel.forEach(p =>{
    p.addEventListener("click",(e)=>{
         if(!confirm("Are you sure cancel this order")){
            e.preventDefault();
        }
    })
})

dot.addEventListener("click",
    ()=>{
        menu.style.display="flex";
        dot.style.display="none";
    }
)

cross.addEventListener("click",
    ()=>{
        menu.style.display="none";
        dot.style.display="flex";
    }
)

let search = document.querySelector('.text');
let content = document.querySelectorAll('.order');


search.addEventListener("keyup", (e)=>{
    let value = e.target.value.toLowerCase().trim();
    content.forEach(p => {
        let data = p.innerHTML.toLowerCase().trim();
        if(data.includes(value)){
            p.style.display='';
        }
        else{
            p.style.display="none";
        }
    })
})
