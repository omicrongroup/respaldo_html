function cuerpodiv(link){
	$("#loading-content").load("empesa?"+link);
	alert('sdf');
	alert($("#link").val());
var pagina = document.getElementById($("#link").val());
	alert(pagina);
document.getElementById("#cuerpo").innerHTML = pagina;
}