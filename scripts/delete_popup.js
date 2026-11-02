/****************/
/* POPUP BORRAR */
/****************/
try{
	const dlt_popup = document.getElementById("dlt_popup");
} catch (e){
	
}
var dlt_popup_shown = false;
function dlt_popup_show(){
	if (dlt_popup_shown === true) {return;}
	dlt_popup_shown = true;
	dlt_popup.classList.replace("ocultar","mostrar");
	dlt_popup.animate([
		{
			visibility: "visible",
			opacity: "0"
		},
		{
			opacity: "1"
		}
	],{ fill: "forwards", duration: 200, easing: "cubic-bezier(0.5, 1, 0.89, 1)"});
}
function dlt_popup_hide(){
	if (dlt_popup_shown === false) {return;}
	dlt_popup_shown = false;
	dlt_popup.classList.replace("mostrar","ocultar");
	dlt_popup.animate([
		{
			visibility: "visible",
			opacity: "1"
		},
		{
			opacity: "0",
			visibility: "hidden",
		}
	],{ fill: "forwards", duration: 200, easing: "cubic-bezier(0.11, 0, 0.5, 0)"});
}
try{
	document.getElementById("dlt_popup_show").addEventListener("click",dlt_popup_show);
	document.getElementById("dlt_popup_hide").addEventListener("click",dlt_popup_hide);
}catch(e){
	
}