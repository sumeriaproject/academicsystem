
function actualizarNotaCriterio(formSaraData,obj){

	criterio   = obj.attr('id');
	estudiante = obj.attr('class');
	porcentaje = obj.attr('porcentaje');
	sum  = 0;
	nota = obj.val();
	nota = nota.replace(",",".");
	obj.val(nota);

	$("#not_final_"+estudiante).html("");
	$("#not_final_porcentaje_"+estudiante).html("");
	$("#not_final_desempenio_"+estudiante).html("");

	if(nota!="" && Number(nota)<3) {
		alert("La nota minima es 3");
		obj.css("background","red");
		return false;
	}
	obj.css("background","transparent");
	if(Number(obj.val())>5) {
		alert("La nota maxima es 5");
		obj.css("background","red");
		return false;
	}
	$("."+estudiante).each(function() {
		$("#not_final_"+estudiante).append("\n("+sum+")");
		sum+=Number($(this).val())*Number($(this).attr('porcentaje')/100);
	});

    if(sum > 0) {
        $("#not_final_"+estudiante).html(sum.toFixed(2));
    }else {
        $("#not_final_"+estudiante).html("");
    }

	$.ajax({
		type: 'GET',
		url: formSaraData,
		data: "&estudiante="+estudiante+"&criterio="+criterio+"&nota="+obj.val(),
		success: function(respuesta) {
			respuesta=jQuery.parseJSON(respuesta);
			if(typeof respuesta.error=="undefined" || respuesta.error==""){
				obj.css("background-color","#E1F5A9");
                if(respuesta.notaFinal != ""){
				    $("#not_final_"+estudiante).html(respuesta.notaFinal.toFixed(2));
                }else{
                    $("#not_final_"+estudiante).html("");
                }
				if(respuesta.notaFinalPorcentaje!=""){
					$("#not_final_porcentaje_"+estudiante).html(respuesta.notaFinalPorcentaje.toFixed(2));
				}
				$("#not_final_desempenio_"+estudiante).html(respuesta.desempenio);

			}else{
                if(sum > 0) {
				    $("#not_final_"+estudiante).html(sum.toFixed(2));
                }else {
                    $("#not_final_"+estudiante).html("");
                }
				$("#not_final_porcentaje_"+estudiante).html("");
				$("#not_final_desempenio_"+estudiante).html("");
        		alert(respuesta.error);
			}
		}
	});
}


function actualizarNotaCualitativa(formSaraData,obj){
	let nota = obj.val();
	estudiante = obj.attr('class');
	$.ajax({
		type: 'GET',
		url: formSaraData,
		data: "&estudiante="+estudiante+"&nota="+obj.val(),
		success: function(respuesta) {
			respuesta=jQuery.parseJSON(respuesta);
			if(typeof respuesta.error=="undefined" || respuesta.error==""){
				obj.css("background-color","#E1F5A9");
			}else{
				obj.css("background","red");
        		alert(respuesta.error);
			}
		}
	});
}
