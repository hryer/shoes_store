// JavaScript Document



function plus()

{

	var a = document.getElementById("qty").value;

	

	if(!isNaN(a)){

	var b = parseInt(a) + 1;

	

	document.getElementById("qty").value = b;

	}

	else

	{

		document.getElementById("qty").value = 1;

	}



}



function minus()

{

	var a = document.getElementById("qty").value;

	

	if(!isNaN(a) && (a > 1 )){

	var b = parseInt(a) - 1;

	

	document.getElementById("qty").value = b;}

	else

	{

		document.getElementById("qty").value = 1;

	}

}