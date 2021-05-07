$(document).ready(function() {
		$('#image_up').bind('change',function() {
				//console.log(this.files);
				var f = this.files;
				document.getElementById("filechoo").innerHTML = (f[0].name + '<br>' +
						'<span class="sml">' +
						'type: ' + f[0].type + ', ' +
						Math.round(f[0].size / 1024) + ' KB</span>');
				document.getElementById("lable_focus").style.display = "none";

						
						
		});

		$('input[type=file]').on('focus', function() {
				$(this).parent().addClass('focus');
		});

		$('input[type=file]').on('blur', function() {
				$(this).parent().removeClass('focus');
		});

});