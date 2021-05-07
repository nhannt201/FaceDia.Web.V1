<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	if(isset($_POST["submit"])) {
		if(!($_FILES['image_up']['name'] == '')) {
			$target_file = basename($_FILES["image_up"]["name"]);
			$uploadOk = 1;
			$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

			 $check = getimagesize($_FILES["image_up"]["tmp_name"]);
			  if($check !== false) {
				//echo "File is an image - " . $check["mime"] . ".";
				$uploadOk = 1;
			  } else {
				echo "File is not an image.";
				$uploadOk = 0;
			  }
			  
			  // Check file size
			if ($_FILES["image_up"]["size"] > 500000) {
			  echo "Sorry, your file is too large.";
			  $uploadOk = 0;
			}

			// Allow certain file formats
			if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
			&& $imageFileType != "gif" ) {
			  echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
			  $uploadOk = 0;
			}
			  
			  if ($uploadOk == 0) {
			  echo "Sorry, your file was not uploaded.";
			// if everything is ok, try to upload file
			} else {
					// data fields for POST request
					//$fields = array("f1"=>"value1", "another_field2"=>"anothervalue");

					// files to upload
					//$filenames = array("https://i.imgur.com/7LbboDo.jpg");

					//$files = array();
					//foreach ($filenames as $f){
					   $files = file_get_contents($_FILES["image_up"]["tmp_name"]);
					//}

					// URL to upload to
					$url = "https://devgoapps.azurewebsites.net/uploadgetresults";


					// curl

					$curl = curl_init();

					//$url_data = http_build_query($data);

					$boundary = uniqid();
					$delimiter = '-------------' . $boundary;

					$post_data=''; //build_data_files($boundary, $files);
					$eol = "\r\n";

						$delimiter = '-------------' . $boundary;

						/**foreach ($fields as $name => $content) {
							$data .= "--" . $delimiter . $eol
								. 'Content-Disposition: form-data; name="' . $name . "\"".$eol.$eol
								. $content . $eol;
						}**/


					  //  foreach ($files as $name => $content) {
							$post_data .= "--" . $delimiter . $eol
								. 'Content-Disposition: form-data; name="tmpimge"; filename="tmpimge"' . $eol
								//. 'Content-Type: image/png'.$eol
								. 'Content-Transfer-Encoding: binary'.$eol
								;

							$post_data .= $eol;
							$post_data .= $files . $eol;
					   // }
						$post_data .= "--" . $delimiter . "--".$eol;


					curl_setopt_array($curl, array(
					  CURLOPT_URL => $url,
					  CURLOPT_RETURNTRANSFER => 1,
					  CURLOPT_MAXREDIRS => 10,
					  CURLOPT_TIMEOUT => 30,
					  //CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
					  CURLOPT_CUSTOMREQUEST => "POST",
					  CURLOPT_POST => 1,
					  CURLOPT_POSTFIELDS => $post_data,
					  CURLOPT_HTTPHEADER => array(
						//"Authorization: Bearer $TOKEN",
						"Content-Type: multipart/form-data; boundary=" . $delimiter,
						"Content-Length: " . strlen($post_data)

					  ),

					  
					));


					//
					$response = curl_exec($curl);

					$info = curl_getinfo($curl);
					//echo "code: ${info['http_code']}";

					//print_r($info['request_header']);

					//var_dump($response);
					//$results =  json_decode($response, true);
					exportResult($response);
				//	var_dump($results);
				//	echo $results['probability'][0][0]."<br>";
					//echo $results['probability'][0][1];
					
					$err = curl_error($curl);

					//echo "error";
					//var_dump($err);
					curl_close($curl);




					/**function build_data_files($boundary, $content){
						$data = '';
						$eol = "\r\n";

						$delimiter = '-------------' . $boundary;

						/**foreach ($fields as $name => $content) {
							$data .= "--" . $delimiter . $eol
								. 'Content-Disposition: form-data; name="' . $name . "\"".$eol.$eol
								. $content . $eol;
						}


					  //  foreach ($files as $name => $content) {
							$data .= "--" . $delimiter . $eol
								. 'Content-Disposition: form-data; name="tmpimge"; filename="tmpimge"' . $eol
								//. 'Content-Type: image/png'.$eol
								. 'Content-Transfer-Encoding: binary'.$eol
								;

							$data .= $eol;
							$data .= $content . $eol;
					   // }
						$data .= "--" . $delimiter . "--".$eol;


						return $data;
					}**/
			}
			}
	}
}
	
function exportResult($results) {
	$expResultMore = '';
	$expResultMoreCan = '';
	$expResultMoreCanLittle = '';
	$decode = json_decode($results, true);	
	foreach($decode['probability'] as $probability) 
	{
			$num = $probability[0];
			$score = $probability[1];
				if (round(($score  * 100), 2) > 10) {
					$expResultMore .= changeNumtoName($num)."|".round(($score  * 100), 2)."<br>";
				} else if (round(($score  * 100), 2) > 5) {
					$expResultMoreCan .= changeNumtoName($num)."|".round(($score  * 100), 2)."<br>";
				} else if (round(($score  * 100), 2) > 0) {
					$expResultMoreCanLittle .= changeNumtoName($num)."|".round(($score  * 100), 2)."<br>";
				}
		//printResult($probability[0], $probability[1]);
	}
		echo "Kha nang cao: <br>".$expResultMore."Kha nang co the: <br>".$expResultMoreCan."Va co it: <br>".$expResultMoreCanLittle;

}
function printResult($num, $score) {
	
	if (round(($score  * 100), 2) > 10) {
		$expResultMore .= changeNumtoName($num)."|".round(($score  * 100), 2)."<br>";
	} else if (round(($score  * 100), 2) > 5) {
		$expResultMoreCan .= changeNumtoName($num)."|".round(($score  * 100), 2)."<br>";
	} else if (round(($score  * 100), 2) > 0) {
		$expResultMoreCanLittle .= changeNumtoName($num)."|".round(($score  * 100), 2)."<br>";
	}
	
}
 function changeNumtoName($num) {
		$s = "";
        switch ($num) {
            case 0:
                $s = "Mụn cám, mụn bã nhờn";//""MunCam_MunBaNhon";
                break;
            case 1:
                $s =  "Mụn đầu đen";
                break;
            case 2:
                $s = "Mụn đầu trắng";
                break;
            case 3:
                $s = "Mụn đinh râu, đầu đinh";
                break;
            case 4:
                $s = "Mụn mủ";
                break;
            case 5:
                $s = "Mụn nốt nang, mụn bọc";
                break;
            case 6:
                $s = "Mụn thịt";
                break;
            case 7:
                $s = "Mụn trứng cá";
                break;
        }
        return $s;
    }