sector_select = document.getElementById("sector");
sector_select.addEventListener("input",sector_selected);

rol_select = document.getElementById("rol");
rol_select.addEventListener("input",rol_selected);

function sector_selected(){
	rol_select.disabled = sector_select.value === "";
	if (sector_select.value === "+") {
		window.location.href = "/anadir_sector";
		return;
	}
}

function rol_selected(){
	if (rol_select.value === "+") {
		window.location.href = "/anadir_rol";
		return;
	}
}

sector_selected();