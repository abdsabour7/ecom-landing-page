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
    alert("s'il vous plâit ,entre votre nom complet.")
    return ;
}
if( phone.value.length !==10){
   alert("s'il vous plait ,entre un numero de telephone valide (10 chiffres)")
   return;
}
alert("succes ! ,votre commande a été reçue .")
});