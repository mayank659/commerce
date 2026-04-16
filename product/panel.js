let search = document.querySelector('.text');
let content = document.querySelectorAll('.content');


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

content.forEach(function(s){
    s.addEventListener("click",()=>{
        let category = s.dataset.name;
        window.location.href = "../main/pro.php?name=" + category;
    })
})