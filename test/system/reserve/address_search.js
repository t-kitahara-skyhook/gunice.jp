function address_search(){
	var add1_val = document.forms["con_frm"].zip1.value;
	var add2_val = document.forms["con_frm"].zip2.value;
	document.getElementById("zip1").disabled = true;
	document.getElementById("zip2").disabled = true;
	document.getElementById("state").disabled = true;
	document.getElementById("address1").disabled = true;
	var ad_script = document.createElement("script");
	ad_script.type= "text/javascript";
	ad_script.src= "./system/reserve/post_zip.php?time=" + new Date().getTime() + "&zip1=" + add1_val + "&zip2=" + add2_val;
	document.body.appendChild(ad_script);
}
function call_back(val){
	switch(val){
		case "none":
			document.getElementById("state").value = "";
			document.getElementById("address1").value = "";
			window.alert("郵便番号を入力してください。");
		break;
		case "error":
			document.getElementById("state").value = "";
			document.getElementById("address1").value = "";
			window.alert("入力された郵便番号をご確認ください。");
		break;
		default:
			val = val.split("_");
			document.getElementById("state").value = val[0];
			document.getElementById("address1").value = val[1];
		break;
	}
	document.getElementById("zip1").disabled = false;
	document.getElementById("zip2").disabled = false;
	document.getElementById("state").disabled = false;
	document.getElementById("address1").disabled = false;
}
