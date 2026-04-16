let dot = document.querySelector('.dot');
let menu = document.querySelector('.menu');
let cross = document.querySelector('.cross');
let search = document.querySelector('#search');
let product = document.querySelectorAll('.product');


product.forEach(function(s){
    s.addEventListener("click",function(){
        let category = this.dataset.name;
        window.location.href= "../product/panel.php?name=" + category;   
    })
})

/* hamburger  */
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

/* hamburger end */ 
search.addEventListener("keyup",
    (e)=>{
        let value = e.target.value.toLowerCase().trim();
        let product = document.querySelectorAll('.product');
        let nothing = document.querySelectorAll('.nothing');
            product.forEach(p => {
                let txt = p.dataset.name.toLowerCase();
                if(txt.includes(value)){
                    p.style.display='';
                    nothing.forEach(e => {
                        e.style.display='';
                    })
                }
                else{
                    p.style.display='none';
                      nothing.forEach(e => {
                        e.style.display='block';
                    })
                }
            })
        }
)
