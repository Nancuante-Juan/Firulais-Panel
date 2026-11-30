/***********/
/* GENERAL */
/***********/
export function obtener_datos(key, def = ""){
	if (ALMAC_FUNCIONA() != true) {return def;} // si el navaegador es incapaz de almacenar datos
	
	if(!localStorage.getItem(key)){ // si es la primera vez que el usuario ingresa
		localStorage.setItem(key, def);
		return def;
	}

	return localStorage.getItem(key);
}

export function guardar_datos(key, def){
	localStorage.setItem(key, def);
}

export function borrar_datos(key){
	localStorage.removeItem(key);
}
// REVISA SI ES COMPATIBLE // https://developer.mozilla.org/en-US/docs/Web/API/Web_Storage_API/Using_the_Web_Storage_API
function ALMAC_FUNCIONA() {
	let storage;
	try {
		storage = window.localStorage;
		const x = "__storage_test__";
		storage.setItem(x, x);
		storage.removeItem(x);
		return true;
	} catch (e) {
		return (
			e instanceof DOMException &&
			e.name === "QuotaExceededError" &&
			// acknowledge QuotaExceededError only if there's something already stored
			storage &&
			storage.length !== 0
		);
	}
}



export function init_cookies(){
	var cook = {};
	var todas = document.cookie.split("; ");
	for (const elem of todas){
		var temp2 = elem.split("=");
		cook[temp2[0]] = temp2[1];
	}
	return cook;
}