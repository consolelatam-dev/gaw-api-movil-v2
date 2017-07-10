$(document).ready(function(){
	var grados = [{
		nombre : "Primero Basico",
		alumnos :[{
			nombre:"andres"
		},{
			nombre :"Julio"
		},{
			nombre : "Alexander"
		}]
	},{
		nombre:"Bachiller en computación",
		alumnos : [{
			nombre : "Santiago"
		},{
			nombre : "Alejandro" 
		}]
	}]
	var nodes = [];
	var edges = [];

	var nod = 0;
	var edg = 2;
	$.each(grados,function(index,value){
		nod++;
		nodes.push({id:nod+"N",label:value.nombre,shapes:'box',color : "#7BE141"});
		$.each(value.alumnos,function(indice,valor){
			edg++;
			nodes.push({id:edg+"E",label:valor.nombre});
			edges.push({from:nod+"N", to:edg+"E"});
		})
	})

    var container = document.getElementById('grafica-cuadro-de-honor');
    var data = {
        nodes: nodes,
        edges: edges
    };
    var options = {
    	physics:{
           stabilization: true,
       },
       fixed: {
		  x:false,
		  y:false
		},
    };

    var network = new vis.Network(container, data, options);

});