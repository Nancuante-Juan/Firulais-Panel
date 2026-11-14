export function corr (text) {
	var t = text.replaceAll("'", "");
	t = t.replaceAll('"', "");
	t = t.replaceAll(";", "");
	t = t.replaceAll("<", "");
	t = t.replaceAll(">", "");
	t = t.replaceAll("&", "");
	t = t.replaceAll("(", "");
	t = t.replaceAll(")", "");
	t = t.replaceAll("{", "");
	t = t.replaceAll("}", "");
	t = t.replaceAll("[", "");
	t = t.replaceAll("]", "");
	t = t.replaceAll("$", "");
	t = t.replaceAll("\\", "");
	return t;
} 