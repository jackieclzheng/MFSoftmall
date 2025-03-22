/**
 * @package Jms Drop Megamenu
 * @version 1.0
 * @Copyright (C) 2009 - 2013 Joommasters.
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 * @Website: http://www.joommasters.com
**/

function checkAll(cbox) {
	var form = document.adminForm;
	var boxs = $(".jms-checkbox");
	if(cbox.checked) 
		cvalue = true;
	else 
		cvalue = false;	
		form.boxchecked.value = '';
	for(i=0;i<boxs.length;i++) {
		boxs[i].checked = cvalue;
	}	
}
function isChecked(c) {
	var form = document.adminForm;
	if(c.checked) 	
		form.boxchecked.value = c.value;
	else if(form.boxchecked.value==c.value)	
		form.boxchecked.value = null;
}
function submitform(task,link) {
	var form = document.adminForm;
	if(task=='add') {
		document.location = link;
	} else if(task=='edit') {
		var form = document.adminForm;
		if(form.boxchecked.value) 
			document.location = link + '&mitem_id=' + form.boxchecked.value;	
		else 
			alert('Please select one item to edit');	
	} else if(task=='deleteMenu'){
		var boxs = $(".jms-checkbox");
		var can_del = false;
		for(i=0;i<boxs.length;i++) {
			if(boxs[i].checked) 
				can_del = true;
		}		
		if(!can_del) {
			alert('Please select one item to delete');			
		} else {
			form.action = link + '&'+ task;	
			form.submit();
		}
	} else if(task=='cStatus'){
		var boxs = $(".jms-checkbox");
		var can_change = false;
		for(i=0;i<boxs.length;i++) {
			if(boxs[i].checked) 
				can_change = true;
		}
		if(!can_change) {
			alert('Please select one item to change');			
		} else {
			form.action = link + '&'+ task;	
			form.submit();
		}	
	}
	return false;
}

function cStatus(id,link,status) {
	var form = document.adminForm;
	$('#' + id).prop('checked', true);	
	form.action = link + '&cStatus&status=' + status;
	form.submit();		
}

function saveorder(link) {
	var form = document.adminForm;
	var boxs = $(".jms-checkbox");
	form.action = link + '&saveorder';	
	for(i=0;i<boxs.length;i++) {
		boxs[i].checked = true;
	}
	form.submit();
}
function changeOrder(id,direction,link) {
	var form = document.adminForm;
	form.boxchecked.value = $('#' + id).val();
	form.action = link + '&reorder&direction=' + direction;
	form.submit();	
}
function _initload() {
	var  jms_box = $('.jms-box');
	jms_box.hide();
	$('#jms-' + $("#type").val()).show();
	//if($("#type").val()=='module' || $("#type").val()=='html' || $("#type").val()=='seperator')
	//	$('#jms-show-title').show();
	if($("#parent_id").val() > 0) {
		$('#jms-fullwidth').hide();
	} else {
		$('#jms-fullwidth').show();	
	}
	
}
$(document).ready(function() {
	_initload();	
	$("#type").change(function() {			
		_initload();
	});
	$("#parent_id").change(function() {			
		_initload();
	});
});