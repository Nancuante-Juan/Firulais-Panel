var timer;

onconnect = (e) => {
	const port = e.ports[0];

	function llamar_a_extender(){
		const xhttp = new XMLHttpRequest();
		xhttp.open("POST", "../meencantaelpene", false);
		xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
		xhttp.send("operacion=ext_sesion");
		timer = setTimeout(llamar_a_extender, 9*60*1000);
		port.postMessage(xhttp.response);
	}

	port.onmessage = (e) => {
		clearTimeout(timer);
		timer = setTimeout(llamar_a_extender, e.data.tiempo);
		port.postMessage(e.data.tiempo/1000);
	};
};

