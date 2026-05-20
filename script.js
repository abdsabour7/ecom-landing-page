/*on va selectionne la button d' achats*/
let achatbtn = document.getElementById("cta-btn");
achatbtn.addEventListener("click",function(){
    let orderSection = document.getElementById("order-section")
    orderSection.scrollIntoView({behavior:'smooth'});
});
let formOrder = document.getElementById("order-form");
formOrder.addEventListener("submit",function(e){
e.preventDefault();
let fullname = document.getElementById("fullname");
let phone = document.querySelector("#phone");
if(fullname.value.trim()===""){
    alert("s'il vous plâit ,entre votre nom complet.");
    return ;
}
if( phone.value.length !==10){
   alert("s'il vous plait ,entre un numero de telephone valide (10 chiffres)");
   return;
}
formOrder.submit(); // JS: "Safi form passed, sifto l PHP!"
});
let temps = document.getElementById("timer");
// on va cree une variable qui contien la valeur de 600 explication : 10 minutes contien 600 seconds
let tempsTotal = 600;
let compteur = setInterval(function(){
let minutes = Math.floor(tempsTotal/60);
// kat-3tik: T-tewani li chyta w ma wslatch t-kamel dqiqa khrra.
let seconds =  Math.floor(tempsTotal%60);
if(seconds<10){
    seconds = "0"+ seconds
}
temps.innerText = minutes +":"+ seconds;
tempsTotal -=1;
if(tempsTotal===0){
clearInterval(compteur);
}
},1000)