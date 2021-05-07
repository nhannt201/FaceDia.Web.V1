  <link rel="stylesheet" href="style.css">
    <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>

  <script type="text/javascript" src='script.js'></script>


<form  action="post.php" method="post" enctype="multipart/form-data">
		<label class="file">
				<div class="filechoo" id="filechoo" ></div>
				<div id="lable_focus">Drop a file or click to select one</div>
				<input type="file" name="image_up" id="image_up">
		</label>
		 <button type="submit" name="submit">Đăng ảnh</button>
</form>
<!--
	TODO:
	 • add clear/reset option
	 • add validation of type and size
	 https://www.w3schools.com/php/php_file_upload.asp
	 https://makitweb.com/how-to-upload-image-file-using-ajax-and-jquery/
-->
