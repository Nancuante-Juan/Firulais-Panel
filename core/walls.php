<?php
require_once $_SERVER['DOCUMENT_ROOT']."/frenos.php";

$imagenes = [
	"assets/walls/alex-sherstnev-HfC2YOdRUM0-unsplash.jpg",
	"assets/walls/annie-spratt-YO2sFzgoZyQ-unsplash.jpg",
	"assets/walls/byme.png",
	"assets/walls/byme2.png",
	"assets/walls/byme3.png",
	"assets/walls/jr-korpa-kYfUbuqJYTc-unsplash.jpg",
	"assets/walls/jr-korpa-tBA_u2bUMfg-unsplash.jpg",
	"assets/walls/ksenia-pixelesse-T2W-T2bLMUQ-unsplash.jpg",
	"assets/walls/liana-s-6oNeacZwYow-unsplash.jpg",
	"assets/walls/liana-s-gSwuhYx7rXg-unsplash.jpg",
	"assets/walls/logan-voss-rQRD53D0tbs-unsplash.jpg",
	"assets/walls/sumaid-pal-singh-bakshi-NoLM3IXNZpc-unsplash.jpg",
	"assets/walls/atul-vinayak-Hgk3y_N0HOI-unsplash.jpg",
	"assets/walls/domingo-alvarez-e-tUXzeXh_JU8-unsplash.jpg",
	"assets/walls/elliott-NzKyvdxxZSo-unsplash.jpg",
	"assets/walls/elliott-OK4Dcn_9_MY-unsplash.jpg",
	"assets/walls/jack-sharp-cm8TqUfDr0k-unsplash.jpg",
	"assets/walls/jr-korpa-GAiBYouv7ng-unsplash.jpg",
	"assets/walls/jr-korpa-jsHAAKKU4xA-unsplash.jpg",
	"assets/walls/jr-korpa-MqakRoLFgQc-unsplash.jpg",
	"assets/walls/kevin-grieve-28SWB-EdRzQ-unsplash.jpg",
	"assets/walls/kevin-grieve-t1eQhRdfVMQ-unsplash.jpg",
	"assets/walls/liana-s-4ack1QCSt54-unsplash.jpg",
	"assets/walls/logan-voss-mQycWWugN84-unsplash.jpg",
	"assets/walls/logan-voss-vGbP9Wjc4BE-unsplash.jpg",
	"assets/walls/lorenzo-borghese-FbWP4BOX02c-unsplash.jpg",
	"assets/walls/marek-piwnicki-Fsr6CwqRU8I-unsplash.jpg",
	"assets/walls/nigel-hoare-nEKc-pgn6vc-unsplash.jpg",
	"assets/walls/ray-zhou-BpafeKmhAIc-unsplash.jpg",
	"assets/walls/sebastian-dario-RcJdyYW3rMM-unsplash.jpg",
	"assets/walls/thomas-couillard-vs-PeYJ0Kms-unsplash.jpg",
	"assets/walls/wolfgang-hasselmann-ExFiWVqUG-4-unsplash.jpg",
	"assets/walls/wolfgang-hasselmann-SL9-binlR_k-unsplash.jpg",
	"assets/walls/yunming-wang-Dy_007aYzqI-unsplash.jpg",
	"assets/walls/zacharie-elbaz-BP8ZkZkWYvU-unsplash.jpg",
	"assets/walls/logan-voss-vGbP9Wjc4BE-unsplash.jpg",
];

function get_wall(){
	global $imagenes;
	return $imagenes[random_int(0, sizeof($imagenes)-1)];
}